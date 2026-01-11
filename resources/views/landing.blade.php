<!doctype html>
<html lang="id" data-bs-theme="dark">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaman User - E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #050505;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .hero-section {
            background: linear-gradient(135deg, #000000 0%, #0a0a2e 50%, #0d6efd 100%);
            padding: 120px 0 80px;
            margin-bottom: 3rem;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            box-shadow: 0 10px 30px rgba(13, 110, 253, 0.15);
        }
        .card {
            background-color: #121212;
            border: 1px solid #2c2c2c;
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            border-color: #0d6efd;
            box-shadow: 0 5px 20px rgba(13, 110, 253, 0.3);
        }
        .btn-primary {
            background: linear-gradient(45deg, #0d6efd, #0a58ca);
            border: none;
        }
        .btn-outline-primary {
            color: #0d6efd;
            border-color: #0d6efd;
        }
        .btn-outline-primary:hover, .btn-outline-primary.active {
            background-color: #0d6efd;
            color: white;
        }
    </style>
  </head>
  <body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
      <div class="container">
        <a class="navbar-brand fw-bold text-uppercase" href="#">AZHARI STORE</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link active" href="#">Beranda</a>
            </li>
            @auth
                <li class="nav-item">
                    <span class="nav-link">Halo, Lyra</span>
                </li>
                @if(Auth::user()->is_admin)
                    <li class="nav-item">
                        <a href="{{ url('/admin') }}" class="nav-link">Admin</a>
                    </li>
                @endif
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link" style="text-decoration: none;">Logout</button>
                    </form>
                </li>
            @else
                <li class="nav-item">
                    <a href="{{ route('login') }}" class="nav-link">Login</a>
                </li>
            @endauth
          </ul>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section text-white">
        <div class="container text-center">
            <h1 class="display-3 fw-bold mb-3">Selamat Datang</h1>
            <p class="lead mb-4 text-light">Temukan Kendaraan terbaik Anda dengan harga terjangkau kualitas premium dan Bergaransi.</p>
            <a href="#produk" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow">Belanja Sekarang</a>
        </div>
    </div>

    <!-- Content Section (Relasi Data) -->
    <div class="container mb-5" id="produk">
        <!-- Kategori -->
        <div class="mb-5 text-center">
            <h4 class="mb-3">Kategori</h4>
            <div class="d-flex justify-content-center gap-2 flex-wrap">
                <a href="{{ route('landing') }}" class="btn btn-outline-primary {{ !request('category') ? 'active' : '' }}">Semua</a>
                @foreach($categories as $category)
                    <a href="{{ route('landing', ['category' => $category->name]) }}" class="btn btn-outline-primary {{ request('category') == $category->name ? 'active' : '' }}">{{ $category->name }}</a>
                @endforeach
            </div>
        </div>

        <!-- Produk -->
        <h2 class="text-center mb-4">Produk Terbaru</h2>
        <div class="row">
            @forelse($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <!-- Placeholder Gambar -->
                    @if($product->image)
                        <img src="{{ str_starts_with($product->image, 'http') ? $product->image : asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-dark text-secondary d-flex align-items-center justify-content-center card-img-top border-bottom border-secondary" style="height: 200px;">
                            <span class="fs-4">Gambar Produk</span>
                        </div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $product->name }}</h5>
                        <p class="card-text text-secondary small">{{ \Illuminate\Support\Str::limit($product->description, 80) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="h5 mb-0 text-info fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            <span class="badge border border-primary text-primary bg-transparent">{{ $product->category->name ?? 'Umum' }}</span>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 pb-3">
                        @php
                            $imageUrl = str_starts_with($product->image, 'http') ? $product->image : asset('storage/' . $product->image);
                        @endphp
                        <button class="btn btn-primary w-100 rounded-pill" onclick="openPaymentModal('{{ addslashes($product->name) }}', {{ $product->price }}, '{{ addslashes(str_replace(["\r", "\n"], ' ', $product->description ?? '')) }}', '{{ $imageUrl }}', '{{ $product->category->name ?? 'Umum' }}')">Beli Sekarang</button>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    Belum ada produk yang tersedia saat ini.
                </div>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-black text-white text-center py-4 mt-auto border-top border-secondary">
        <div class="container">
            <small>&copy; {{ date('Y') }} E-Commerce Filament. All rights reserved.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Modal Pembayaran -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white border-secondary">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title" id="paymentModalLabel">Detail Pembayaran</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="paymentForm">
                        <!-- Detail Produk -->
                        <div class="d-flex gap-3 mb-4 align-items-start">
                            <img id="modalProductImage" src="" class="rounded" style="width: 100px; height: 100px; object-fit: cover;">
                            <div>
                                <h5 id="modalProductNameDisplay" class="fw-bold mb-1"></h5>
                                <span id="modalProductCategory" class="badge bg-primary mb-2"></span>
                                <h5 id="modalProductPriceDisplay" class="text-info fw-bold mb-0"></h5>
                            </div>
                        </div>
                        <p id="modalProductDescription" class="text-secondary small mb-3 border-bottom border-secondary pb-3"></p>

                        <!-- Hidden Inputs untuk Logic JS -->
                        <input type="hidden" id="productName">
                        <input type="hidden" id="productPrice">

                        <hr class="border-secondary">
                        <div class="mb-3">
                            <label for="buyerName" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control bg-black text-white border-secondary" id="buyerName" required placeholder="Masukkan nama anda">
                        </div>
                        <div class="mb-3">
                            <label for="buyerAddress" class="form-label">Alamat Pengiriman</label>
                            <textarea class="form-control bg-black text-white border-secondary" id="buyerAddress" rows="3" required placeholder="Masukkan alamat lengkap"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="paymentMethod" class="form-label">Metode Pembayaran</label>
                            <select class="form-select bg-black text-white border-secondary" id="paymentMethod">
                                <option value="Transfer Bank">Transfer Bank (BCA/Mandiri)</option>
                                <option value="COD">Bayar di Tempat (COD)</option>
                                <option value="E-Wallet">E-Wallet (OVO/GoPay)</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-success" onclick="processPayment()">Konfirmasi Pembayaran</button>
                </div>
            </div>
        </div>
    </div>
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>

    <script>
        function openPaymentModal(name, price, description, image, category) {
            // Set Data untuk Tampilan
            document.getElementById('modalProductNameDisplay').innerText = name;
            document.getElementById('modalProductCategory').innerText = category;
            document.getElementById('modalProductDescription').innerText = description;
            document.getElementById('modalProductImage').src = image;
            document.getElementById('modalProductPriceDisplay').innerText = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(price);

            // Set Data untuk Form (Hidden)
            document.getElementById('productName').value = name;
            const priceInput = document.getElementById('productPrice');
            priceInput.dataset.price = price; 
            
            new bootstrap.Modal(document.getElementById('paymentModal')).show();
        }

        async function processPayment() {
            const name = document.getElementById('buyerName').value;
            const address = document.getElementById('buyerAddress').value;
            const product = document.getElementById('productName').value;
            const price = document.getElementById('productPrice').dataset.price; // Ambil harga asli (angka)

            if(!name || !address) {
                alert('Harap lengkapi nama dan alamat!');
                return;
            }

            // Tutup modal dulu
            const modalElement = document.getElementById('paymentModal');
            const modalInstance = bootstrap.Modal.getInstance(modalElement);
            modalInstance.hide();

            try {
                // Panggil Backend untuk minta Snap Token
                const response = await fetch('/payment/token', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        name: name,
                        address: address,
                        product_name: product,
                        price: price
                    })
                });

                const data = await response.json();

                if (data.token) {
                    // Munculkan Popup Midtrans
                    window.snap.pay(data.token, {
                        onSuccess: function(result){
                            alert("Pembayaran Berhasil!");
                            console.log(result);
                            location.reload();
                        },
                        onPending: function(result){
                            alert("Menunggu Pembayaran!");
                            console.log(result);
                        },
                        onError: function(result){
                            alert("Pembayaran Gagal!");
                            console.log(result);
                        },
                        onClose: function(){
                            alert('Anda menutup popup tanpa menyelesaikan pembayaran');
                        }
                    });
                } else {
                    alert('Gagal mendapatkan token pembayaran: ' + (data.error || 'Unknown error'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan sistem.');
            }
        }
    </script>
  </body>
</html>