@extends('layouts.apps')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background-color: #f5f7fa !important; /* background saja, tidak mengubah teks navbar */
    }

    .card {
        border-radius: 15px;
    }

    .badge-animated {
        animation: pulse 1.5s ease-in-out infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.05); opacity: 0.85; }
        100% { transform: scale(1); opacity: 1; }
    }

    .section-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #0d6efd;
        margin-bottom: 12px;
    }

    .info-label {
        font-weight: 500;
        color: #495057;
    }

    .info-value {
        font-weight: 600;
        color: #212529;
    }

    .back-btn {
        transition: all 0.3s;
    }

    .back-btn:hover {
        transform: scale(1.03);
    }

    /* Tidak mengubah warna navbar/link */
    .navbar, .nav-link {
        color: white !important;
    }
</style>

<div class="container py-5">
    <div class="card shadow-sm fade-in border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">🧾 Detail Pesanan</h4>
            <a href="{{ route('seller.orders') }}" class="btn btn-light btn-sm back-btn">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card-body">
            <div class="row gy-4">

                <!-- Informasi Produk -->
                <div class="col-md-6">
                    <div class="section-title">📦 Informasi Produk</div>
                    <div class="mb-2">
                        <span class="info-label">Nama Produk:</span><br>
                        <span class="info-value">{{ $order->produk->nama_produk ?? '-' }}</span>
                    </div>
                    <div class="mb-2">
                        <span class="info-label">Jumlah:</span><br>
                        <span class="info-value">{{ $order->jumlah }}</span>
                    </div>
                    <div class="mb-2">
                        <span class="info-label">Harga Satuan:</span><br>
                        <span class="info-value">Rp {{ number_format($order->harga_satuan, 0, ',', '.') }}</span>
                    </div>
                    <div class="mb-2">
                        <span class="info-label">Total Harga:</span><br>
                        <span class="info-value text-success">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="mb-2">
                        <span class="info-label">Status:</span><br>
                        <span class="badge bg-{{ 
                            $order->status == 'sudah dikirim' ? 'success' : 
                            ($order->status == 'sedang dikemas' ? 'warning text-dark' : 'secondary') 
                        }} badge-animated">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>

                <!-- Informasi Pembeli -->
                <div class="col-md-6">
                    <div class="section-title">👤 Informasi Pembeli</div>
                    <div class="mb-2">
                        <span class="info-label">Nama:</span><br>
                        <span class="info-value">{{ $order->pembayaran->user->name ?? '-' }}</span>
                    </div>
                    <div class="mb-2">
                        <span class="info-label">Email:</span><br>
                        <span class="info-value">{{ $order->pembayaran->user->email ?? '-' }}</span>
                    </div>
                    <div class="mb-2">
                        <span class="info-label">Alamat:</span><br>
                        <span class="info-value">{{ $order->alamat ?? '-' }}</span>
                    </div>
                    <div class="mb-2">
                        <span class="info-label">Tanggal Pesanan:</span><br>
                        <span class="info-value">{{ $order->created_at->format('d-m-Y H:i') }}</span>
                    </div>
                </div>
            </div>

            <div class="text-end mt-4">
                <a href="{{ route('seller.orders') }}" class="btn btn-outline-primary px-4 rounded-pill back-btn">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Pesanan
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Font Awesome -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
@endsection
