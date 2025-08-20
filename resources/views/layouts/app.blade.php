<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $title ?? 'Admin' }}</title>

    <!-- Styles -->
    <link rel="shortcut icon" href="{{ asset('assets/img/logo.png') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
        integrity="sha512-Fo3rlrZj/k7ujTnHg4CGR2D7kSs0v4LLanw2qksYuRlEzO+tcaEPQogQ0KaoGN26/zrn20ImR1DfuLWnOo7aBA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-custom shadow-sm py-3">
            <div class="container">
                @auth
                    <a class="navbar-brand" href="{{ route('admin.home') }}"><b>CimahiMart</b></a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                        <span class="navbar-toggler-icon text-dark pt-2"><i class="fas fa-bars"></i></span>
                    </button>
                @else
                    <a class="navbar-brand" href="{{ url('/') }}"><b>CimahiMart</b></a>
                @endauth

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto">
                        @auth
                            <li class="nav-item">
                                <a class="nav-link active" href="{{ route('admin.home') }}">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="{{ route('admin.produk') }}">Product Data</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="{{ route('admin.sales_report') }}">Sales Report</a>
                            </li>

                            @if(auth()->user()->role === 'admin')
                                <li class="nav-item dropdown">
                                    <a id="userManagementDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                        Manage Accounts
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userManagementDropdown">
                                        <a class="dropdown-item"
                                            href="{{ route('admin.users', ['role' => 'customer']) }}">Customers</a>
                                        <a class="dropdown-item"
                                            href="{{ route('admin.users', ['role' => 'seller']) }}">Sellers</a>
                                        <a class="dropdown-item"
                                            href="{{ route('admin.users', ['role' => 'admin']) }}">Admins</a>
                                    </div>
                                </li>
                            @endif

                            @if(auth()->user()->role === 'seller')
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('seller.rating_review') }}">Rating & Review</a>
                                </li>
                            @endif

                            <li class="nav-item dropdown">
                                @if(auth()->user()->role === 'admin')
                                    @php
                                        $unreadNotifications = \App\Models\Notification::where('admin_id', auth()->user()->id)
                                            ->where('is_read', false)
                                            ->orderBy('created_at', 'desc')
                                            ->get();
                                        $unreadCount = $unreadNotifications->count();
                                    @endphp
                                    <a id="notificationDropdown" class="nav-link dropdown-toggle position-relative" href="#"
                                        role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                        v-pre>
                                        <i class="fas fa-bell"></i>
                                        @if($unreadCount > 0)
                                            <span
                                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                                {{ $unreadCount }}
                                                <span class="visually-hidden">unread notifications</span>
                                            </span>
                                        @endif
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown"
                                        style="width: 300px; max-height: 400px; overflow-y: auto;">
                                        <h6 class="dropdown-header">Notifications</h6>
                                        @if($unreadCount === 0)
                                            <p class="dropdown-item text-center">No new notifications</p>
                                        @else
                                            @foreach($unreadNotifications as $notification)
                                                <a href="{{ route('notifications.read', $notification->id) }}" class="dropdown-item">
                                                    {{ $notification->message }}
                                                    <br>
                                                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                                </a>
                                            @endforeach
                                        @endif
                                    </div>
                                @endif
                            </li>
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ auth()->user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    @if(auth()->user()->role === 'admin')
                                        <a class="dropdown-item" href="{{ route('admin.reviews') }}">Manage Reviews</a>
                                    @endif
                                    <a class="dropdown-item" href="{{ route('admin.profil') }}">Account Profile</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @else
                            @if(Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if(Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>

        <div class="clearfix mt-5"></div>

        <main class="py-3">
            @yield('content')
        </main>

        <div class="clearfix mt-5 pt-4"></div>

        <!-- Footer -->
        <footer class="footer bg-light py-4">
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
                        <a href="#" class="text-terhubung me-2"><i class="fab fa-newspaper"></i></a>
                        <a href="#" class="text-terhubung me-2"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-terhubung me-2"><i class="fab fa-youtube"></i></a>
                        <a href="#" class="text-terhubung"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
        </footer>

        <div class="copyright text-center py-3 bg-dark text-white">
            &copy; {{ date('Y') }} CimahiMart All Rights Reserved
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>

    @yield('javascript')
</body>

</html>