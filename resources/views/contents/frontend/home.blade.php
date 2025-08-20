@extends('layouts.frontend')

@section('content')

<style>
    /* Atur ukuran gambar carousel max height 450px */
    #carouselId img,
    #carouselOfflineStore img {
        max-height: 450px;
        object-fit: cover;
    }

    .promosi {
        background: linear-gradient(to right, #fde68a, #fcd34d);
        font-weight: bold;
        color: #78350f;
        font-size: 1rem;
        white-space: nowrap;
        overflow: hidden;
        position: relative;
    }

    .scrolling-text {
        display: inline-block;
        padding-left: 100%;
        animation: scroll-left 15s linear infinite;
    }

    @keyframes scroll-left {
        0% { transform: translateX(0%); }
        100% { transform: translateX(-100%); }
    }
</style>

<!-- promosi -->
<div class="promosi pt-3 pb-3">
    <div class="container text-center tickerwrapper">
        <div class="scrolling-text sliding-banner">
            Dapatkan Kesempatan Spesial! Nikmati Diskon Ekstra 20% untuk Setiap Pembelian Lebih dari 3 Barang di Toko Baju Kami! Jelajahi dan Temukan Gaya Unik yang Merepresentasikan Anda. Rasakan Kebebasan Berbelanja dengan Koleksi Penuh Inspirasi di Sini!
        </div>
    </div>
</div>
<!-- end promosi -->

<!-- carousel -->
<div id="carouselId" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner" role="listbox">
        <div class="carousel-item active">
            <img src="{{ asset('assets/img/cimohay.jpg') }}" class="img-fluid w-100" alt="First slide">
        </div>
        <div class="carousel-item">
            <img src="{{ asset('assets/img/sidebar.jpg') }}" class="img-fluid w-100" alt="Second slide">
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselId" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselId" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<div class="container mt-5">
    <div class="row">
        <div class="col-sm-9 mx-auto">
            <!-- product -->
            <div class="product">
                <h4 class="mb-4"><b>Terbaru</b></h4>
                @include('components.frontend.produk_list')
            </div>
            <!-- end product -->

        </div>
    </div>
</div>
@endsection

@section('javascript')
    <!-- Add your JavaScript code here if needed -->
@endsection
