@extends('layouts.apps')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    .rating-star {
        color: #ffc107;
        font-size: 1.2rem;
    }
    .card-review {
        transition: all 0.3s ease-in-out;
        border-radius: 16px;
    }
    .card-review:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    }
    .review-badge {
        background-color: #17a2b8;
        color: white;
        font-size: 0.8rem;
        padding: 4px 10px;
        border-radius: 12px;
    }
</style>

<div class="container mt-5">
    <h2 class="text-center text-primary mb-4 animate__animated animate__fadeInDown">Rating & Review </h2>

    @if($reviews->isEmpty())
        <div class="alert alert-info text-center animate__animated animate__fadeInUp">
            <i class="fas fa-comment-dots"></i> There are no ratings and reviews for your product yet.
        </div>
    @else
        <div class="row">
            @foreach($reviews as $review)
                <div class="col-md-6 col-lg-4 mb-4 animate__animated animate__fadeInUp">
                    <div class="card card-review shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $review->produk->nama_produk ?? 'Produk tidak ditemukan' }}</h5>

                            <div class="mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star rating-star {{ $i <= $review->rating ? '' : 'text-muted' }}"></i>
                                @endfor
                                <span class="ms-2 review-badge">{{ $review->rating }} / 5</span>
                            </div>

                            <p class="card-text text-muted">"{{ $review->review_text }}"</p>

                            <hr class="my-2">

                            <div class="d-flex justify-content-between align-items-center">
                                <small><i class="fas fa-user"></i> {{ $review->user->name ?? 'Pembeli tidak ditemukan' }}</small>
                                <small><i class="fas fa-clock"></i> {{ $review->created_at->format('d-m-Y') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $reviews->links() }}
        </div>
    @endif
</div>
@endsection
