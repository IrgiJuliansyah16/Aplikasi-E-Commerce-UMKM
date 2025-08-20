@extends('layouts.dashboard')

@php
    use App\Models\Kategori;
@endphp

@section('content')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        .store-container {
            background: #ffffff;
            border-radius: 16px;
            padding: 40px 30px;
            margin-top: 50px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease-in-out;
            opacity: 0;
            transform: translateY(20px);
        }

        .store-header {
            display: flex;
            align-items: center;
            border-bottom: 1px solid #f1f1f1;
            padding-bottom: 24px;
            margin-bottom: 24px;
        }

        .store-avatar {
            width: 100px;
            height: 100px;
            border-radius: 14px;
            overflow: hidden;
            margin-right: 25px;
            background-color: #e6f0ff; /* light blue background replacing #fff4ec */
            display: flex;
            justify-content: center;
            align-items: center;
            border: 2px solid #007bff; /* blue replacing #ff5722 */
        }

        .store-avatar img {
            width: 70px;
            height: 70px;
            object-fit: contain;
        }

        .store-title {
            font-size: 28px;
            font-weight: 700;
            color: #212121;
        }

        .store-subinfo {
            color: #757575;
            font-size: 14px;
            margin-top: 6px;
        }

        .badge-modern {
            background-color: #007bff; /* blue */
            color: #fff;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-left: 12px;
        }

        .store-info p {
            font-size: 16px;
            color: #424242;
            margin-bottom: 16px;
            display: flex;
            align-items: flex-start;
            transition: background 0.3s;
            padding: 6px;
            border-radius: 8px;
        }

        .store-info p:hover {
            background-color: #f9f9f9;
        }

        .store-info i {
            color: #007bff; /* blue */
            margin-right: 12px;
            font-size: 18px;
            width: 24px;
            text-align: center;
        }

        .info-label {
            min-width: 160px;
            font-weight: 600;
            color: #333;
        }

        .store-info a {
            color: #007bff; /* blue */
            text-decoration: none;
            font-weight: 600;
        }

        .store-info a:hover {
            text-decoration: underline;
        }

        .btn-actions {
            margin-top: 20px;
        }

        .btn-actions button,
        .btn-actions a.btn-primary {
            background-color: #007bff; /* blue */
            color: white;
            border: none;
            padding: 8px 16px;
            margin-right: 10px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-actions button:hover,
        .btn-actions a.btn-primary:hover {
            background-color: #0056b3; /* dark blue for hover */
        }

        @media (max-width: 768px) {
            .store-header {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .store-avatar {
                margin-bottom: 16px;
            }

            .info-label {
                min-width: 120px;
            }
        }
    </style>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="store-container" id="storeCard">
                    <div class="store-header">
                        <div class="store-avatar">
                            @php
                                $kategoriName = strtolower($store->kategori->nama_kategori ?? '');
                                switch ($kategoriName) {
                                    case 'fashion':
                                        $iconUrl = 'https://cdn-icons-png.flaticon.com/512/892/892458.png';
                                        break;
                                    case 'kuliner':
                                        $iconUrl = 'https://cdn-icons-png.flaticon.com/512/3075/3075977.png';
                                        break;
                                    case 'elektronik':
                                        $iconUrl = 'https://cdn-icons-png.flaticon.com/512/1042/1042333.png';
                                        break;
                                    case 'kesehatan':
                                        $iconUrl = 'https://cdn-icons-png.flaticon.com/512/3275/3275473.png';
                                        break;
                                    default:
                                        $iconUrl = 'https://cdn-icons-png.flaticon.com/512/3721/3721810.png'; // default icon
                                        break;
                                }
                            @endphp
                            @if($store->profile_image)
                                <img src="{{ asset('storage/profile_images/' . $store->profile_image) }}"
                                    alt="Store Photo {{ $store->nama_usaha }}" />
                            @else
                                <img src="{{ $iconUrl }}" alt="Icon {{ ucfirst($kategoriName) }}">
                            @endif
                        </div>
                        <div>
                            <div class="store-title">
                                {{ $store->nama_usaha ?? 'Store Name' }}
                                <span class="badge-modern" title="Star+ Shop">Star+</span>
                            </div>
                            <div class="store-subinfo">
                                @php
                                    $lastLogin = $store->last_login_at ?? null;
                                @endphp
                                Active
                                {{ $lastLogin ? \Carbon\Carbon::parse($lastLogin)->diffForHumans() : 'New Member' }}
                            </div>
                            <div class="btn-actions">
                                <a href="{{ route('chat.show', ['userId' => $store->id]) }}" class="btn btn-primary">
                                    <i class="fas fa-comments"></i> Chat
                                </a>
                                <button id="followBtn" class="btn btn-primary">
                                    <i class="fas fa-plus"></i>
                                    <span id="followBtnText">{{ $isFollowing ? 'Unfollow' : 'Follow' }}</span>
                                </button>
                                <span id="followerCount" class="badge-modern" style="font-size: 14px; margin-left: 10px;">
                                    {{ $followerCount }} Followers
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="store-info">
                        <p title="Store address"><i class="fas fa-map-marker-alt"></i><span class="info-label">Address:</span>
                            {{ $store->address ?? 'Address not available' }}</p>
                        <p title="Store contact"><i class="fas fa-phone-alt"></i><span class="info-label">Phone Number:</span>
                            {{ $store->no_hp ?? 'Not available' }}</p>
                        <p><i class="fas fa-list" title="Business category"></i><span class="info-label">Business Category:</span>
                            {{ $store->kategori->nama_kategori ?? '-' }}</p>
                        <p><i class="fas fa-star" title="Store rating"></i><span class="info-label">Rating:</span>
                            @if($averageRating)
                                {{ number_format($averageRating, 1) }} / 5
                                <span class="badge-modern" style="background-color: #ffc107; color: #000;">&#9733;</span>
                            @else
                                No ratings yet
                            @endif
                        </p>
                        <p><i class="fas fa-comments" title="Number of reviews"></i><span class="info-label">Number of Reviews:</span> {{ $reviewCount ?? 0 }}</p>
                        <p class="d-flex align-items-center">
                            <i class="fas fa-box-open" title="Number of products"></i>
                            <span class="info-label">Number of Products:</span>
                            <a href="{{ route('customer.toko.produk', ['id' => $store->id]) }}">
                                {{ $store->produk()->count() }} products
                            </a>

                            <a href="{{ route('customer.toko.produk', ['id' => $store->id]) }}"
                                class="btn btn-sm btn-outline-primary ms-3">
                                <i class="fas fa-store"></i> View Store
                            </a>
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Interactive JavaScript --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const storeCard = document.getElementById('storeCard');
            storeCard.style.opacity = 0;
            storeCard.style.transform = 'translateY(20px)';

            setTimeout(() => {
                storeCard.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                storeCard.style.opacity = 1;
                storeCard.style.transform = 'translateY(0)';
            }, 100);

            const followBtn = document.getElementById('followBtn');
            const followerCountSpan = document.getElementById('followerCount');
            const followBtnText = document.getElementById('followBtnText');

            // Get CSRF token from meta tag
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            followBtn.addEventListener('click', function (e) {
                e.preventDefault(); // prevent reload or other default actions

                const storeId = {{ $store->id }};
                const isFollowing = followBtnText.textContent.trim() === 'Unfollow';
                const url = isFollowing ? `/customer/unfollow/${storeId}` : `/customer/follow/${storeId}`;

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({})
                })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Failed to process request.');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.followerCount !== undefined) {
                            followerCountSpan.textContent = data.followerCount + ' Followers';
                            followBtnText.textContent = isFollowing ? 'Follow' : 'Unfollow';
                        } else if (data.message) {
                            alert(data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred. Please try again.');
                    });
            });
        });
    </script>
@endsection
