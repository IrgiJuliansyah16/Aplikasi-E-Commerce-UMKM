<div class="card rounded shadow-sm p-3 mb-4">
    <div class="position-relative image-wrapper">
        <a href="{{ url('produk/'.$produk->id) }}">
            <img src="{{ url('fotoproduk/', $produk->gambar) }}" alt="{{ $produk->nama_produk }}" class="product-image w-100 shadow-sm">
        </a>
        @if($produk->stock > 0)
            <span class="badge bg-dark position-absolute top-0 end-0 m-2" style="border-radius: 50%; padding: 0.5em 0.6em; font-size: 0.8rem;">
                {{ $produk->stock }}
            </span>
        @endif
    </div>
    <h5 class="mt-3 mb-1 text-primary fw-bold">Rp{{ number_format($produk->harga_jual) }},-</h5>
    <a href="{{ url('produk/'.$produk->id) }}" class="text-decoration-none fw-semibold text-dark">{{ $produk->nama_produk }}</a>
    <p class="text-muted mt-1">Stok: {{ $produk->stock }}</p>
</div>

<style>
.image-wrapper {
    position: relative;
    overflow: hidden;
    border-radius: 15px;
}
.product-image {
    height: 300px;
    object-fit: cover;
    border-radius: 12px;
    transition: transform 0.4s ease;
}
.image-wrapper:hover .product-image {
    transform: scale(1.05);
}
</style>
