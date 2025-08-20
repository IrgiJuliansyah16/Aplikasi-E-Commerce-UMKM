<style>
    .card-product {
        background: #fff;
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
        white-space: normal;
        word-wrap: break-word;
        overflow-wrap: break-word;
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

<!-- Desktop Version -->
<div class="d-none d-lg-block">
    <div class="row">
        @foreach($produk as $r)
        <div class="col-md-3 mb-4">
            <div class="card-product h-100">
                <a href="{{ route('customer.produk', ['id' => $r->id]) }}">
                    <img src="{{ url('fotoproduk/'.$r->gambar) }}" alt="{{ $r->nama_produk }}">
                </a>
                <h6 class="text-primary mt-2">Rp{{ number_format($r->harga_jual) }},-</h6>
                <a href="{{ route('customer.produk', ['id' => $r->id]) }}" class="text-produk">{{ $r->nama_produk }}</a>
                <div class="text-stock">Stok: {{ $r->stock }}</div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Mobile Version -->
<div class="d-lg-none">
    <div class="row">
        @foreach($produk as $r)
        <div class="col-6 mb-3">
            <div class="card-product h-100">
                <a href="{{ route('customer.produk', ['id' => $r->id]) }}">
                    <img src="{{ url('fotoproduk/'.$r->gambar) }}" alt="{{ $r->nama_produk }}">
                </a>
                <h6 class="text-primary mt-2">Rp{{ number_format($r->harga_jual) }},-</h6>
                <a href="{{ route('customer.produk', ['id' => $r->id]) }}" class="text-produk">{{ $r->nama_produk }}</a>
                <div class="text-stock">Stok: {{ $r->stock }}</div>
            </div>
        </div>
        @endforeach
    </div>
</div>
