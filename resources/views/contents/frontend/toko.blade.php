@extends('layouts.frontend')

@section('content')
<div class="container mt-4">
    <div class="row">
        <!-- Store Info Section -->
        <div class="col-md-4">
            <div class="card p-3 mb-4">
                <h3 class="mb-3">{{ $store->nama_usaha ?? 'Nama Toko' }}</h3>
                <p><strong>Alamat:</strong> {{ $store->address ?? 'Alamat tidak tersedia' }}</p>
                <p><strong>Nomor HP:</strong> {{ $store->no_hp ?? 'Nomor HP tidak tersedia' }}</p>
                <p><strong>Kategori Usaha:</strong> {{ $store->kategori ? $store->kategori->nama_kategori : '-' }}</p>
                <p><strong>Rating:</strong> 
                    @if($averageRating)
                        {{ number_format($averageRating, 1) }} / 5
                        <span class="text-warning">&#9733;</span>
                    @else
                        Belum ada rating
                    @endif
                </p>
                <p><strong>Jumlah Review:</strong> {{ $reviewCount ?? 0 }}</p>
                <p><strong>Jumlah Produk:</strong> 
                    <a href="{{ route('home.produkByStore', ['id' => $store->id]) }}">
                        {{ $store->produk()->count() }} produk
                    </a>
                </p>
            </div>
        </div>

        <!-- Products Section -->
        <div class="col-md-8">
            <h4 class="mb-3">Produk dari Toko ini</h4>
            @include('components.frontend.produk_list_by_store', ['produk' => $products])
            <div class="mt-3">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
