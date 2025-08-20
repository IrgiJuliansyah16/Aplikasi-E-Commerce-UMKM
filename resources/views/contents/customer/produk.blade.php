@extends('layouts.dashboard')

@section('content')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        .product-card {
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
            background-color: #fff;
            padding: 30px;
            margin-top: 60px;
            transition: all 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.15);
        }

        .image-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
        }

        .product-image {
            border-radius: 12px;
            object-fit: cover;
            height: 300px;
            width: 100%;
            transition: transform 0.4s ease;
        }

        .image-wrapper:hover .product-image {
            transform: scale(1.05);
        }

        .stock-overlay {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8rem;
            font-weight: bold;
            z-index: 10;
        }

        .product-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2c3e50;
            border-bottom: 3px solid #dee2e6;
            padding-bottom: 12px;
            margin-bottom: 30px;
            white-space: normal;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .product-info-label {
            font-weight: 600;
            color: #6c757d;
        }

        .btn-cart,
        .btn-view-store,
        .btn-primary {
            transition: all 0.3s ease-in-out;
        }

        .btn-cart:hover,
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.4);
        }

        .btn-chat-seller {
            border-radius: 10px;
            padding: 10px 20px;
            transition: all 0.3s ease-in-out;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-chat-seller:hover {
            background-color: #0d6efd;
            color: #fff;
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
            transform: translateY(-2px);
        }

        .price-text {
            font-size: 1.8rem;
            color: #28a745;
            font-weight: bold;
        }

        .fade-in {
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <div class="container fade-in">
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
                                <img src="{{ url('fotoproduk', $edit->gambar) }}" class="product-image shadow-sm"
                                    alt="Product Image">
                                @if($edit->stock <= 0)
                                    <div class="stock-overlay">Out of Stock</div>
                                @endif
                            </div>
                        </div>

                        <!-- Product Details -->
                        <div class="col-md-7">
                            <div class="mb-3">
                                <span class="product-info-label">Category:</span><br>
                                <a href="{{ route('customer.kategori', ['id' => $edit->id_kategori]) }}"
                                    class="text-decoration-none text-primary">
                                    {{ $edit->kategori->nama_kategori ?? '-' }}
                                </a>
                            </div>

                            <div class="mb-3">
                                <span class="product-info-label">Store Name:</span><br>
                                <strong>{{ $edit->user->nama_usaha ?? '-' }}</strong><br>
                                <a href="{{ route('customer.toko', ['id' => $edit->user->id]) }}"
                                    class="btn btn-sm btn-outline-primary btn-view-store mt-1">
                                    <i class="fas fa-store"></i> View Store
                                </a>
                            </div>

                            <div class="mb-3">
                                <span class="product-info-label">Product Name:</span><br>
                                {{ $edit->nama_produk }}
                            </div>

                            <div class="mb-3">
                                <span class="product-info-label">Selling Price:</span><br>
                                <div class="price-text">Rp{{ number_format($edit->harga_jual) }},-</div>
                            </div>

                            <div class="mb-3">
                                <span class="product-info-label">Stock:</span><br>
                                {{ $edit->stock }}
                            </div>

                            <div class="mb-3">
                                <span class="product-info-label">Description:</span><br>
                                {{ $edit->deskripsi }}
                            </div>

                            <!-- Cart and Ask Product Buttons -->
                            <div class="text-center mt-4">
                                @if($edit->stock > 0)
                                    <div class="d-flex justify-content-center flex-wrap gap-2">
                                        <!-- Add to Cart Button -->
                                        <form action="{{ route('keranjang.tambah', $edit->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="btn btn-success btn-cart">
                                                <i class="fas fa-cart-plus me-1"></i> Add to Cart
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Ask Product Button -->
                                    <div class="mt-3">
                                        <a href="{{ route('chat.show', ['userId' => $edit->user->id, 'productId' => $edit->id]) }}"
                                            class="btn btn-outline-primary btn-chat-seller"
                                            title="Click to ask the seller directly">
                                            <i class="fas fa-comments fa-lg"></i>
                                            <span class="fw-semibold">Ask About This Product</span>
                                        </a>
                                    </div>
                                @else
                                    <button type="button" class="btn btn-secondary btn-cart" disabled>
                                        <i class="fas fa-box-open me-1"></i> Out of Stock
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const productCard = document.querySelector('.product-card');
            productCard.classList.add('fade-in');
        });
    </script>
@endsection
