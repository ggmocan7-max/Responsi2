<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Menampilkan halaman depan user.
     */
    public function index(Request $request)
    {
        // 1. Ambil semua kategori (untuk filter/menu jika diperlukan)
        $categories = Category::all();

        // 2. Ambil produk terbaru beserta relasi kategorinya
        // 'with' digunakan agar query lebih cepat (Eager Loading)
        // 'latest' akan mengurutkan dari yang baru diupload
        $query = Product::with('category')->latest();

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('name', $request->category);
            });
        }

        $products = $query->get();

        // 3. Kirim data ke view
        // Pastikan Anda memiliki file: resources/views/landing.blade.php
        return view('landing', compact('categories', 'products'));
    }
}