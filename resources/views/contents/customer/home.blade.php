@extends('layouts.dashboard')

@section('content')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f0f4f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #334155;
        }

        .promosi {
            background: linear-gradient(90deg, #facc15, #f59e0b);
            font-weight: 700;
            color: #78350f;
            font-size: 1.1rem;
            white-space: nowrap;
            overflow: hidden;
            position: relative;
            box-shadow: 0 4px 6px rgba(250, 204, 21, 0.4);
            cursor: pointer;
            user-select: none;
        }

        .scrolling-text {
            display: inline-block;
            padding-left: 100%;
            animation: scroll-left 12s linear infinite;
            font-family: 'Poppins', sans-serif;
            letter-spacing: 0.05em;
        }

        @keyframes scroll-left {
            0% {
                transform: translateX(0%);
            }

            100% {
                transform: translateX(-100%);
            }
        }

        .carousel-item img {
            max-height: 480px;
            object-fit: cover;
            border-radius: 15px;
            width: 100%;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease;
        }

        .carousel-item img:hover {
            transform: scale(1.05);
        }

        .carousel-caption {
            background-color: rgba(0, 0, 0, 0.6);
            border-radius: 15px;
            padding: 1.2rem 1.5rem;
            font-family: 'Poppins', sans-serif;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        .section-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: #1e293b;
            border-left: 6px solid #2563eb;
            padding-left: 18px;
            margin-bottom: 25px;
            font-family: 'Poppins', sans-serif;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .official {
            border-radius: 20px;
            background: #ffffff;
            padding: 35px;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        .official:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }

        .img-store {
            max-height: 340px;
            object-fit: cover;
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .img-store:hover {
            transform: scale(1.03);
        }

        .btn-outline-primary {
            transition: 0.4s ease-in-out;
            font-weight: 600;
            border-width: 2px;
            padding: 8px 18px;
            font-size: 0.9rem;
            border-radius: 8px;
        }

        .btn-outline-primary:hover {
            background-color: #2563eb;
            color: white;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.6);
        }

        /* Back to top button */
        #backToTopBtn {
            position: fixed;
            bottom: 40px;
            right: 40px;
            z-index: 9999;
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 50%;
            width: 48px;
            height: 48px;
            font-size: 24px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.6);
            display: none;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s ease;
        }

        #backToTopBtn:hover {
            background-color: #1e40af;
        }
        .store-scroll-container {
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 10px;
        }

        .store-scroll-inner {
            display: flex;
            gap: 1rem;
        }
    </style>

    <!-- PROMOTION -->
    <div class="promosi py-2">
        <div class="container text-center">
            <div class="scrolling-text">
                🌟 Support Local Products of Central Cimahi! Enjoy Special Discounts and the Best Quality from Trusted UMKM 🌟
            </div>
        </div>
    </div>

    <!-- CAROUSEL -->
    <div id="carouselId" class="carousel slide mt-4" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('assets/img/cimohay.jpg') }}" alt="Promo 1">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Shop Smart, Support UMKM</h5>
                    <p>Join the proud movement of Cimahi-made products!</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('assets/img/sidebar.jpg') }}" alt="Promo 2">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Quality Handmade Products</h5>
                    <p>Creative works from Central Cimahi residents</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselId" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselId" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- MAIN CONTENT -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-10 mx-auto">

                <!-- NEW PRODUCTS -->
                <div class="product mb-5">
                    <h4 class="section-title"><i class="fas fa-star text-warning me-1"></i>New Products</h4>
                    @include('components.customer.produk_list')
                </div>

                <!-- STORES IN CIMAHIMART -->
                @if(isset($stores) && $stores->count() > 0)
                    <div class="official mb-5">
                        <h4 class="section-title"><i class="fas fa-store-alt me-2 text-primary"></i><b>Stores in CimahiMart</b></h4>
                        <div id="carouselCimahiMartStores" class="store-scroll-container">
                            <div class="store-scroll-inner d-flex">
                                @foreach($stores as $store)
                                    <div class="card official text-center p-3 me-3" style="flex: 0 0 300px; scroll-snap-align: start;">
                                        @php
                                            $categoryName = $store->kategori->nama_kategori ?? '';
                                            $iconClass = 'fa-store';
                                            switch (strtolower($categoryName)) {
                                                case 'makanan':
                                                case 'food':
                                                    $iconClass = 'fa-utensils';
                                                    break;
                                                case 'minuman':
                                                case 'drink':
                                                    $iconClass = 'fa-coffee';
                                                    break;
                                                case 'fashion':
                                                    $iconClass = 'fa-tshirt';
                                                    break;
                                                case 'elektronik':
                                                case 'electronics':
                                                    $iconClass = 'fa-tv';
                                                    break;
                                                case 'kecantikan':
                                                case 'beauty':
                                                    $iconClass = 'fa-spa';
                                                    break;
                                            }
                                        @endphp
                                        <div class="mb-3" style="font-size: 5rem; color: #3b82f6;">
                                            <i class="fas {{ $iconClass }}"></i>
                                        </div>
                                        <h5 class="mb-0">{{ $store->nama_usaha }}</h5>
                                        <p class="text-muted">{{ $store->address }}</p>
                                        <a href="{{ route('customer.toko', $store->id) }}"
                                            class="btn btn-outline-primary btn-sm mt-2">View Store</a>
                                        @auth
                                            @php
                                                $isFollowing = auth()->user()->following()->where('store_id', $store->id)->exists();
                                            @endphp
                                            <button
                                                class="btn btn-sm mt-2 ms-2 follow-btn {{ $isFollowing ? 'btn-danger' : 'btn-outline-secondary' }}"
                                                data-store-id="{{ $store->id }}"
                                                data-following="{{ $isFollowing ? '1' : '0' }}">
                                                <i class="fas fa-{{ $isFollowing ? 'minus' : 'plus' }}"></i>
                                                {{ $isFollowing ? 'Unfollow' : 'Follow' }}
                                            </button>
                                        @endauth
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <!-- UMKM Notification for Kecamatan Cimahi Tengah -->
                <div class="official mb-5">
                    <div class="row align-items-center">
                        <div class="col-12 text-center">
                            <h4><i class="fas fa-bullhorn me-2 text-warning"></i><b>UMKM Notification - Kecamatan Cimahi Tengah</b></h4>
                            <p class="text-muted fs-5">
                                Discover the latest updates and announcements from UMKM in Kecamatan Cimahi Tengah. Support local businesses and stay informed about community events and promotions.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- POPULAR PRODUCTS -->
                <div class="popular mb-5">
                    <h4 class="section-title"><i class="fas fa-fire text-danger me-1"></i>Popular Products</h4>
                    @include('components.customer.produk_list')
                </div>

                <!-- RATINGS AND REVIEWS WITH CAROUSEL -->
                @if(isset($approvedReviews) && $approvedReviews->count() > 0)
                    <div class="reviews-section mb-5">
                        <h4 class="section-title"><i class="fas fa-star text-warning me-1"></i>Ratings and Reviews</h4>

                        <div id="carouselReviews" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @foreach($approvedReviews->chunk(3) as $chunkIndex => $reviewChunk)
                                    <div class="carousel-item @if($chunkIndex == 0) active @endif">
                                        <div class="row g-4">
                                            @foreach($reviewChunk as $review)
                                                <div class="col-md-4">
                                                    <div class="card shadow-sm h-100">
                                                        <div class="card-body d-flex flex-column">
                                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                                <strong>{{ $review->user->name ?? 'User' }}</strong>
                                                                <span>
                                                                    @for($i = 1; $i <= 5; $i++)
                                                                        <i class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}"></i>
                                                                    @endfor
                                                                </span>
                                                            </div>
                                                            <p class="card-text flex-grow-1">{{ $review->review_text }}</p>
                                                            <small class="text-muted">Product:
                                                                {{ $review->produk->nama_produk ?? 'Product not found' }}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselReviews" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselReviews" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
@endsection

@section('javascript')
<script>
    // Scroll to Popular Products when clicking promotion
    document.querySelector('.promosi')?.addEventListener('click', () => {
        document.querySelector('.popular')?.scrollIntoView({ behavior: 'smooth' });
    });

    // Main carousel autoplay with fade effect
    const carousel = document.querySelector('#carouselId');
    if (carousel) {
        new bootstrap.Carousel(carousel, {
            interval: 5000,
            ride: 'carousel',
            pause: false,
            wrap: true
        });
    }

    // Auto slide carousel for reviews with fade effect
    const carouselReviews = document.querySelector('#carouselReviews');
    if (carouselReviews) {
        new bootstrap.Carousel(carouselReviews, {
            interval: 4000,
            ride: 'carousel',
            pause: 'hover',
            wrap: true
        });
    }

    // Back to top button functionality
    const backToTopBtn = document.createElement('button');
    backToTopBtn.id = 'backToTopBtn';
    backToTopBtn.innerHTML = '<i class="fas fa-chevron-up"></i>';
    document.body.appendChild(backToTopBtn);

    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            backToTopBtn.style.display = 'flex';
        } else {
            backToTopBtn.style.display = 'none';
        }
    });

    backToTopBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Follow / Unfollow AJAX
    document.querySelectorAll('.follow-btn').forEach(button => {
        button.addEventListener('click', function () {
            const storeId = this.dataset.storeId;
            const isFollowing = this.dataset.following === '1';
            const token = '{{ csrf_token() }}';
            const url = isFollowing ? `/customer/unfollow/${storeId}` : `/customer/follow/${storeId}`;

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
            })
            .then(response => response.json())
            .then(data => {
                this.dataset.following = isFollowing ? '0' : '1';
                this.classList.toggle('btn-outline-secondary');
                this.classList.toggle('btn-danger');
                this.innerHTML = isFollowing ? '<i class="fas fa-plus"></i> Follow' : '<i class="fas fa-minus"></i> Unfollow';
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Action failed. Please try again later.');
            });
        });
    });
</script>
@endsection
