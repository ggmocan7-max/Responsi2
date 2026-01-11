<?php

namespace App\Filament\Resources\Products;

use App\Models\Product;
use App\Models\Category;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Support\Icons\Heroicon;
use BackedEnum;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static BackedEnum|string|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Produk';
    protected static ?string $pluralModelLabel = 'Produk';
    protected static ?string $slug = 'products';

    // FORM pakai Schema (Filament v3)
    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('name')
                ->label('Nama Produk')
                ->required()
                ->maxLength(255),

            Textarea::make('description')
                ->label('Deskripsi')
                ->rows(4),

            TextInput::make('price')
                ->label('Harga Produk')
                ->numeric()
                ->required(),

            Select::make('category_id')
                ->label('Kategori')
                ->options(Category::pluck('name', 'id'))
                ->required(),

            FileUpload::make('image')
                ->label('Gambar Produk')
                ->image()
                ->disk('public')
                ->directory('products')
                ->visibility('public')
                ->required(),
        ]);
    }

    // TABLE pakai Table (Filament v3)
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->label('Gambar')->circular()->disk('public'),
                TextColumn::make('name')->label('Nama Produk')->searchable(),
                TextColumn::make('description')->label('Deskripsi')->limit(50),
                TextColumn::make('price')->label('Harga')->money('IDR', true),
                TextColumn::make('category.name')->label('Kategori'),
            ]);
            // Tidak perlu ->actions() di v3, sudah otomatis ada Edit/Delete
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}