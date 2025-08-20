<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin' }}</title>

    <!-- Styles -->
    <link rel="shortcut icon" href="{{ asset('assets/img/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <div id="app">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-md navbar-custom shadow-sm py-3">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}"><b>CimahiMart</b></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon text-dark pt-2"><i class="fas fa-bars"></i></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto">
                        @auth
                            @if(auth()->user()->role === 'seller')
                                <li class="nav-item">
                                    <a class="nav-link active" href="{{ route('seller.home', ['id' => auth()->user()->id]) }}">
                                        Dashboard
                                        @if(isset($unreadNotificationsCount) && $unreadNotificationsCount > 0)
                                            <span class="badge bg-danger ms-1">{{ $unreadNotificationsCount }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link active" href="{{ route('seller.produk') }}">Products</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link active" href="{{ route('seller.sales_report') }}">Sales Reports </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link active" href="{{ route('seller.orders') }}">Manage Orders</a>
                                </li>
                            @endif

                            <!-- Dropdown User -->
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('seller.profil') }}">My Profile</a>
                                    <a class="dropdown-item" href="{{ route('seller.notifications') }}">
                                        Notifications
                                        @if(isset($unreadNotificationsCount) && $unreadNotificationsCount > 0)
                                            <span class="badge bg-danger ms-1">{{ $unreadNotificationsCount }}</span>
                                        @endif
                                    </a>
                                    <a class="dropdown-item" href="{{ route('seller.toko') }}"> My Store</a>
                                    <a class="dropdown-item" href="{{ route('seller.chat.rooms') }}">Chat</a>
                                    <a class="dropdown-item" href="{{ route('seller.rating_review') }}">Rating & Review</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">Register</a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>

        <div class="clearfix mt-5"></div>

        <!-- Main Content -->
        <main>
            @yield('content')
        </main>

        <div class="clearfix mt-5 pt-4"></div>

        <!-- Footer -->
        <div
            class="footer pt-4 {{ auth()->check() && auth()->user()->role === 'seller' ? 'bg-primary text-white' : 'bg-light' }}">
            <div class="container">
                <div class="row">
                    <div class="col-sm-8">
                        <h4>Need Help</h4>
                        <p>Phone Number: +62 881022400271</p>
                        <p>Email: Cimahimart@gmail.com</p>
                    </div>
                    <div class="col-sm-4">
                        <h4>Stay Connected With Us</h4>
                        <a href="#" class="text-terhubung me-2"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-terhubung me-2"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-terhubung me-2"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-terhubung me-2"><i class="fab fa-youtube"></i></a>
                        <a href="#" class="text-terhubung me-2"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="copyright bg-primary text-white py-3">
            <div class="container text-center">
                Copyright &copy; {{ date('Y') }} CimahiMart. All Rights Reserved.
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    @yield('javascript')
</body>

</html>