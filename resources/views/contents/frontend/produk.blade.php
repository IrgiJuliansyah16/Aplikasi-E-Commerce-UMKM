@extends('layouts.frontend')

@section('content')
<style>
    .product-card {
        border-radius: 12px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.07);
        background-color: #fff;
        padding: 25px;
        margin-top: 60px;
    }

    .image-wrapper {
        position: relative;
    }

    .product-image {
        border-radius: 10px;
        object-fit: cover;
        height: 300px;
        width: 100%;
    }

    .stok-overlay {
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
        background-color: rgba(0, 0, 0, 0.6);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.8rem;
        font-weight: bold;
        z-index: 10;
    }

    .product-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #343a40;
        border-bottom: 2px solid #dee2e6;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }

    .product-info-label {
        font-weight: 600;
        color: #6c757d;
    }

    .btn-cart {
        font-weight: 500;
        border-radius: 10px;
        padding: 10px 20px;
    }

    .harga-text {
        font-size: 1.6rem;
        color: #198754;
        font-weight: bold;
    }
</style>

<div class="container">
    @if (session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="product-card">
                <div class="product-title"><i class="fas fa-box-open me-1 text-primary"></i> {{ $title }}</div>
                <div class="row g-4">
                    <!-- Product Image -->
                    <div class="col-md-5">
                        <div class="image-wrapper">
                            <img src="{{ url('fotoproduk', $edit->gambar) }}" class="product-image shadow-sm" alt="Gambar Produk">
                            @if($edit->stock <= 0)
                                <div class="stok-overlay">
                                    Stok Habis
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Product Details -->
                    <div class="col-md-7">
                        <div class="mb-3">
                            <span class="product-info-label">Kategori:</span><br>
                            <a href="{{ route('home.kategori', ['category' => $edit->id_kategori]) }}" class="text-decoration-none text-primary">
                                {{ $edit->kategori->nama_kategori ?? '-' }}
                            </a>
                        </div>

                        <div class="mb-3">
                            <span class="product-info-label">Nama Usaha:</span><br>
                            <a href="{{ route('customer.toko', ['id' => $edit->user->id]) }}" class="text-decoration-none text-primary">
                                {{ $edit->user->nama_usaha ?? '-' }}
                            </a>
                        </div>

                        <div class="mb-3">
                            <span class="product-info-label">Nama Produk:</span><br>
                            {{ $edit->nama_produk }}
                        </div>

                        <div class="mb-3">
                            <span class="product-info-label">Harga Jual:</span><br>
                            <div class="harga-text">Rp{{ number_format($edit->harga_jual) }},-</div>
                        </div>

                        <div class="mb-3">
                            <span class="product-info-label">Stok:</span><br>
                            {{ $edit->stock }}
                        </div>

                        <div class="mb-3">
                            <span class="product-info-label">Deskripsi:</span><br>
                            {{ $edit->deskripsi }}
                        </div>

                        <!-- Tambah ke Keranjang -->
                        <div class="text-center mt-4">
                            <form action="{{ route('keranjang.tambah', $edit->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                @if($edit->stock > 0)
                                    <button type="submit" class="btn btn-success btn-cart">
                                        <i class="fas fa-cart-plus me-1"></i> Tambah Ke Keranjang
                                    </button>
                                @else
                                    <button type="button" class="btn btn-secondary btn-cart" disabled>
                                        <i class="fas fa-box-open me-1"></i> Stok Habis
                                    </button>
                                @endif
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
@endsection
