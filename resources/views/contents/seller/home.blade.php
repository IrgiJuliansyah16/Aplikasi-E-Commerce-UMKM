@extends('layouts.apps')

@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <style>
        .card-custom {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease-in-out;
        }

        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .circle-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 1.5rem;
        }

        .progress-bar-animated {
            transition: width 1s ease-in-out;
        }

        .list-group-item-warning {
            background-color: #fff3cd !important;
        }

        .hover-shadow:hover {
            background-color: #f8f9fa;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
    </style>

    <div class="container py-4">
        <h3 class="mb-4 fw-bold animate__animated animate__fadeInDown">
            <i class="fas fa-tachometer-alt me-2 text-primary"></i>Seller Dashboard
        </h3>

        <div class="row g-4">

            <!-- Total Uploaded Products -->
            <div class="col-md-6">
                <div class="card card-custom shadow-sm h-100 animate__animated animate__fadeInLeft">
                    <div class="card-body d-flex align-items-center">
                        <div class="me-3">
                            <div class="bg-primary text-white circle-icon">
                                <i class="fas fa-box"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Total Uploaded Products</h6>
                            <h4 class="fw-bold text-primary" id="productCount">0</h4>
                            <div class="progress mt-2" style="height: 6px;">
                                <div id="productBar" class="progress-bar bg-primary progress-bar-animated"
                                    style="width: 0%;"></div>
                            </div>
                            <small class="text-muted">Number of products you have uploaded</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Sold Products -->
            <div class="col-md-6">
                <div class="card card-custom shadow-sm h-100 animate__animated animate__fadeInRight">
                    <div class="card-body d-flex align-items-center">
                        <div class="me-3">
                            <div class="bg-success text-white circle-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Total Sold Products</h6>
                            <h4 class="fw-bold text-success" id="soldCount">0</h4>
                            <div class="progress mt-2" style="height: 6px;">
                                <div id="soldBar" class="progress-bar bg-success progress-bar-animated" style="width: 0%;">
                                </div>
                            </div>
                            <small class="text-muted">Number of products sold</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notifications -->
        <div class="mt-5 animate__animated animate__fadeInUp">
            <h4 class="mb-3">🔔 Latest Notifications</h4>
            <div class="border rounded shadow-sm bg-light p-3" style="max-height: 320px; overflow-y: auto;" id="notificationList">
                @forelse($notifications as $notification)
                    <a href="{{ $notification->link ?? '#' }}" class="text-decoration-none text-dark notification-item" data-id="{{ $notification->id }}">
                        <div
                            class="d-flex align-items-start p-3 mb-2 rounded 
                                    {{ $notification->is_read ? 'bg-white' : 'bg-warning bg-opacity-25 border-start border-4 border-warning' }} shadow-sm hover-shadow">
                            <div class="me-3">
                                <i class="fas fa-bell fa-lg text-primary"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ $notification->message }}</div>
                                <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                            </div>
                            @if(!$notification->is_read)
                                <span class="badge bg-warning text-dark ms-2">New</span>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="alert alert-info text-center m-0">No new notifications.</div>
                @endforelse
            </div>
        </div>
        <!-- Rating and Review Summary -->
        <div class="mt-5 row g-4 animate__animated animate__fadeInUp">
            <h4 class="mb-3">Rating & Review Summary</h4>
            <div class="col-md-6">
                <div class="card card-custom shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="me-3">
                            <div class="bg-warning text-white circle-icon">
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Average Rating</h6>
                            <h4 class="fw-bold text-warning">{{ number_format($averageRating, 2) }}</h4>
                            <small class="text-muted">Based on your product reviews</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-custom shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="me-3">
                            <div class="bg-info text-white circle-icon">
                                <i class="fas fa-comments"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Total Reviews</h6>
                            <h4 class="fw-bold text-info">{{ $reviewCount }}</h4>
                            <small class="text-muted">Total reviews of your products</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script>
        $(document).ready(function () {
            // Count up animation
            function animateCount(id, target, barId) {
                let count = 0;
                const increment = Math.ceil(target / 40);
                const interval = setInterval(() => {
                    count += increment;
                    if (count >= target) {
                        count = target;
                        clearInterval(interval);
                    }
                    document.getElementById(id).innerText = count;
                    const percentage = Math.min((count / (target || 1)) * 100, 100);
                    document.getElementById(barId).style.width = percentage + "%";
                }, 25);
            }

            const totalProducts = parseInt('{{ $totalProducts }}');
            const totalSold = parseInt('{{ $totalSold }}');

            animateCount("productCount", totalProducts, "productBar");
            animateCount("soldCount", totalSold, "soldBar");

            // Click notification to mark as read
            $('#notificationList a.notification-item').on('click', function(e) {
                e.preventDefault();
                const notifId = $(this).data('id');
                const self = $(this);

                $.ajax({
                    url: "{{ route('seller.notifications.markSingleRead') }}",
                    method: "POST",
                    data: JSON.stringify({ id: notifId }),
                    contentType: "application/json",
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        if (data.success) {
                            self.find('.badge').remove();
                            self.find('div.d-flex').removeClass('bg-warning bg-opacity-25 border-start border-4 border-warning').addClass('bg-white');
                        }
                    },
                    error: function(err) {
                        console.error(err);
                    }
                });
            });
        });
    </script>
@endsection
