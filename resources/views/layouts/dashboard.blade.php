<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'CimahiMart' }}</title>

    <link rel="shortcut icon" href="{{ asset('assets/img/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
        integrity="sha512-Fo3rlrZj/k7ujTnHg4CGR2D7kSs0v4LLanw2qksYuRlEzO+tcaEPQogQ0KaoGN26/zrn20ImR1DfuLWnOo7aBA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <div id="app">
        <!-- Navigation Bar -->
        <nav class="navbar navbar-expand-md navbar-custom shadow-sm py-3 fixed-top">
            <div class="container">
                <a class="navbar-brand" href="{{ route('customer.home') }}"><b>CimahiMart</b></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon text-dark pt-2"><i class="fas fa-bars"></i></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('customer.home') }}">Home</a>
                        </li>
                        @foreach($kategori as $r)
                            <li class="nav-item">
                                <a class="nav-link active" href="{{ route('customer.kategori', ['id' => $r->id]) }}">{{ $r->nama_kategori }}</a>
                            </li>
                        @endforeach
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('customer.keranjang') }}">
                                Cart
                                <span class="badge bg-danger">
                                    {{ session('keranjang') ? count(session('keranjang')) : 0 }}
                                </span>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            @if(auth()->check())
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('customer.profil') }}">
                                        My Profile
                                    </a>
                                    <a class="dropdown-item" href="{{ route('customer.sales_report') }}">
                                        Payment History
                                    </a>
                                    <a class="dropdown-item" href="{{ route('customer.order_history') }}">
                                        Order History
                                    </a>
                                    <a class="dropdown-item" href="{{ route('customer.rating_review') }}">
                                        Rating & Review
                                    </a>
                                    <a class="dropdown-item" href="{{ route('customer.chat.index', ['userId' => auth()->user()->id]) }}">
                                        Chat
                                    </a>
                                    <div class="divider"></div>
                                    <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                    document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            @else
                                <a class="nav-link" href="{{ route('register') }}">Register</a>
                            @endif
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="#" data-bs-toggle="modal" data-bs-target="#ModalSearch"
                                tabindex="-1" aria-disabled="true">
                                <i class="fas fa-search"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main>
            @yield('content')
        </main>

        <!-- Footer -->
        <div class="footer" style="background-color: #007bff; color: white;">
            <div class="container">
                <div class="row">
                    <div class="col-sm-8">
                        <h4>Need Help</h4>
                        <p>Phone Number: +62 881022400271</p>
                        <p>Email: Cimahimart@gmail.com</p>
                    </div>
                    <div class="col-sm-4">
                        <h4>Stay Connected With Us</h4>
                        <a href="#" class="text-connected"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-connected"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-connected"><i class="fab fa-newspaper"></i></a>
                        <a href="#" class="text-connected"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-connected"><i class="fab fa-youtube"></i></a>
                        <a href="#" class="text-connected"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright" style="background-color: #007bff; color: white;">
            <div class="container text-center">
                Copyright &copy; <?= date('Y');?> {{ config('FashionTrend') }} All Rights Reserved
                <br>
                CimahiMart
            </div>
        </div>

        <!-- Modal for Search -->
        <div class="modal fade" id="ModalSearch" data-backdrop="static" data-keyboard="false" tabindex="-1"
            aria-labelledby="staticBackdrop" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">
                            <i class="fas fa-search mr-2"></i> Search Products
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="get" action="{{ route('customer.search') }}">
                        <div class="modal-body">
                            <div class="form-group">
                                <input type="text" name="keyword" autocomplete="off" class="form-control"
                                    placeholder="Search here!">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Search</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    @yield('javascript')
</body>

</html>
