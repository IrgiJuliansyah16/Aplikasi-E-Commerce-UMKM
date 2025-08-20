@extends('layouts.dashboard')

@section('content')
<style>
    .card-product {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        padding: 15px;
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
    }

    .card-product:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    }

    .card-product img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 10px;
    }

    .text-produk {
        color: #0d6efd;
        font-weight: 600;
        font-size: 15px;
        text-decoration: none;
    }

    .text-produk:hover {
        text-decoration: underline;
    }

    .text-stock {
        font-size: 14px;
        color: #555;
        margin-top: 5px;
    }

    @media (max-width: 576px) {
        .card-product img {
            height: 140px;
        }

        .text-produk {
            font-size: 14px;
        }
    }
</style>

<div class="container mt-4">
    <h3 class="mb-4">Products from {{ $store->nama_usaha ?? 'Store' }}</h3>
    <div class="row">
        @foreach($products as $product)
        <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="card-product">
                <a href="{{ route('customer.produk', ['id' => $product->id]) }}">
                    <img src="{{ url('fotoproduk/'.$product->gambar) }}" alt="{{ $product->nama_produk }}">
                </a>
                <h6 class="text-primary mt-2">Rp{{ number_format($product->harga_jual) }},-</h6>
                <a href="{{ route('customer.produk', ['id' => $product->id]) }}" class="text-produk">{{ $product->nama_produk }}</a>
                <div class="text-stock">Stock: {{ $product->stock }}</div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
