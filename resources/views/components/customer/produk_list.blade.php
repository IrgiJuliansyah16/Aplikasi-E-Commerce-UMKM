<style>
    .produk-grid {
        display: flex;
        gap: 1.5rem;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        -webkit-overflow-scrolling: touch;
        padding-bottom: 1rem;
        flex-wrap: nowrap;
    }

    .produk-grid::-webkit-scrollbar {
        height: 8px;
    }

    .produk-grid::-webkit-scrollbar-thumb {
        background-color: rgba(37, 99, 235, 0.6);
        border-radius: 4px;
    }

    .produk-grid::-webkit-scrollbar-track {
        background-color: transparent;
    }

    .card-product {
        background-color: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        transition: 0.3s;
        display: flex;
        flex-direction: column;
        height: 100%;
        text-align: center;
        flex: 0 0 220px;
        scroll-snap-align: start;
    }

    .card-product:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .card-product img {
        height: 200px;
        object-fit: cover;
        width: 100%;
    }

    .text-produk {
        text-decoration: none;
        color: #111827;
        font-weight: 600;
        font-size: 1rem;
        display: block;
        margin-top: 0.5rem;
    }

    .text-stock {
        font-size: 0.9rem;
        color: #6b7280;
        margin-bottom: 0.5rem;
    }
</style>

<div class="produk-grid">
    @foreach($produk as $r)
        <div class="card-product">
            <a href="{{ route('customer.produk', ['id' => $r->id]) }}">
                <img src="{{ url('fotoproduk/'.$r->gambar) }}" alt="{{ $r->nama_produk }}">
            </a>
            <div class="p-3">
                <h5 class="text-produk">Rp{{ number_format($r->harga_jual) }},-</h5>
                <a href="{{ route('customer.produk', ['id' => $r->id]) }}" class="text-produk">{{ $r->nama_produk }}</a>
                <div class="text-stock">Stok: {{ $r->stock }}</div>
            </div>
        </div>
    @endforeach
</div>
