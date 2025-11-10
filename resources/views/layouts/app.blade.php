<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laravel E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.lineicons.com/3.0/lineicons.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-md bg-white shadow-sm" id="top">
        <div class="container-fluid">

            {{-- LOGO --}}
            <a class="navbar-brand" href="/">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" width="70">
            </a>

            {{-- TOGGLER (MENU HP) --}}
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- MENU --}}
            <div class="collapse navbar-collapse" id="mainNavbar">

                {{-- LEFT MENU --}}
                @auth
                <ul class="navbar-nav me-auto mb-2 mb-md-0">
                    <li class="nav-item me-3">
                        <a class="nav-link  text-dark nav-underline-hover" href="/">Home</a>
                    </li>
                    <li class="nav-item me-3">
                        <a class="nav-link text-dark nav-underline-hover" href="{{ route('products.index') }}">Product</a>
                    </li>
                    <li class="nav-item me-3">
                        <a class="nav-link text-dark nav-underline-hover" href="#feature">Feature</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark nav-underline-hover" href="#about">About Us</a>
                    </li>
                </ul>
                @endauth

                {{-- RIGHT MENU --}}
                <ul class="navbar-nav ms-auto mb-2 mb-md-0">

                    {{-- Guest --}}
                    @guest
                    <li class="nav-item me-3">
                        <a class="nav-link text-dark nav-underline-hover" href="{{ route('login') }}">Sign In</a>
                    </li>
                    <li class="nav-item me-3">
                        <a class="nav-link text-dark nav-underline-hover" href="{{ route('register') }}">Sign Up</a>
                    </li>
                    @endguest

                    {{-- Auth --}}
                    @auth
                    <li class="nav-item">
                        <a href="{{ route('cart.index') }}" class="nav-link text-dark nav-underline-hover">
                            Cart
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('orders.index') }}" class="nav-link text-dark nav-underline-hover">
                            Order
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-dark" href="#" id="navbarDropdown" data-bs-toggle="dropdown">
                            <i class="bi bi-person-fill fs-5"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.show') }}">Profil</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            @if(Auth::user()->role === 'admin')
                            <li>
                                <a class="dropdown-item text-danger" href="/admin">
                                    <i class="bi bi-cart fs-5"></i> Admin Dashboard
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            @endif
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    Logout
                                </a>
                            </li>

                        </ul>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                    @endauth

                </ul>

            </div>
        </div>
    </nav>


    @yield('full_width_content')

    <div class="container my-4">
        @if(session('success'))
        <div class="alert alert-danger">
            {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-warning">
            {{ session('error') }}
        </div>
        @endif

        @yield('content')
    </div>
    <footer class="bg-light pt-5">
        <div class="container">
            <div class="row pb-5">
                <div class="col-xl-6 col-lg-4 col-sm-12 mb-4 mb-lg-0">
                    <div class="mb-4">
                        <div class="mb-3">
                            <a href="javascript:void(0)">
                                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="img-fluid" style="max-height: 40px;">
                            </a>
                        </div>
                        <p class="text-secondary">
                            Lorem Ipsum is simply dummy text of the printing and
                            typesetting industry.
                        </p>
                    </div>
                    <div class="mt-4">
                        <h5 class="fw-semibold mb-3">Download Our App Now!</h5>
                        <ul class="list-unstyled d-flex">
                            <li class="me-2">
                                <a href="javascript:void(0)" class="d-inline-block shadow-sm rounded-3 transition-hover-up">
                                    <img src="https://cdn.ayroui.com/1.0/images/footer/app-store.svg" alt="App Store" class="img-fluid" style="max-width: 140px;" />
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0)" class="d-inline-block shadow-sm rounded-3 transition-hover-up">
                                    <img src="https://cdn.ayroui.com/1.0/images/footer/play-store.svg" alt="Play Store" class="img-fluid" style="max-width: 140px;" />
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-xl-2 col-lg-2 col-sm-4 mb-3 mb-sm-0">
                    <div class="footer-link">
                        <h6 class="fst-italic mb-3">Company</h6>
                        <ul class="list-unstyled">
                            <li class="my-2"><a href="#about" class="text-decoration-none text-secondary">About</a></li>
                            <li class="my-2"><a href="javascript:void(0)" class="text-decoration-none text-secondary">Contact</a></li>
                            <li class="my-2"><a href="javascript:void(0)" class="text-decoration-none text-secondary">Marketing</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-xl-2 col-lg-3 col-sm-4 mb-3 mb-sm-0">
                    <div class="footer-link">
                        <h6 class="fst-italic mb-3">Services</h6>
                        <ul class="list-unstyled">
                            <li class="my-2"><a href="{{ route('products.index') }}" class="text-decoration-none text-secondary">Products</a></li>
                            <li class="my-2"><a href="javascript:void(0)" class="text-decoration-none text-secondary">Business</a></li>
                            <li class="my-2"><a href="javascript:void(0)" class="text-decoration-none text-secondary">Developer</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-xl-2 col-lg-3 col-sm-4">
                    <div class="footer-contact">
                        <h6 class="fst-italic mb-3">Help & Support</h6>
                        <ul class="list-unstyled">
                            <li class="mb-3 d-flex align-items-start">
                                <i class="lni lni-map-marker me-2 mt-1 text-danger"></i>
                                <span class="text-secondary">Tangerang City</span>
                            </li>
                            <li class="mb-3">
                                <i class="lni lni-phone-set me-2 text-danger"></i>
                                <span class="text-secondary">+88 556 88545</span>
                            </li>
                            <li class="mb-3">
                                <i class="lni lni-envelope me-2 text-danger"></i>
                                <span class="text-secondary">support@theboys.com</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <hr class="m-0">

            <div class="py-3">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="d-md-flex justify-content-between align-items-center text-center">
                            <p class="text-secondary mb-2 mb-md-0">Copyright © 2027 TheBoys. All Rights Reserved</p>
                            <ul class="list-unstyled d-flex justify-content-center m-0">
                                <li class="mx-2">
                                    <a href="javascript:void(0)" class="text-secondary fs-5">
                                        <i class="lni lni-facebook-filled"></i>
                                    </a>
                                </li>
                                <li class="mx-2">
                                    <a href="javascript:void(0)" class="text-secondary fs-5">
                                        <i class="lni lni-twitter-original"></i>
                                    </a>
                                </li>
                                <li class="mx-2">
                                    <a href="javascript:void(0)" class="text-secondary fs-5">
                                        <i class="lni lni-instagram-filled"></i>
                                    </a>
                                </li>
                                <li class="mx-2">
                                    <a href="javascript:void(0)" class="text-secondary fs-5">
                                        <i class="lni lni-linkedin-original"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <style>
        .nav-underline-hover {
            position: relative;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .nav-underline-hover::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: black;
            transition: width 0.3s ease;
        }

        .nav-underline-hover:hover::after {
            width: 100%;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cartCountElement = document.getElementById('cart-count');
            const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');

            if (cartCountElement && addToCartButtons.length > 0) {
                addToCartButtons.forEach(button => {
                    button.addEventListener('click', function(event) {
                        let currentCount = parseInt(cartCountElement.textContent) || 0;
                        let newCount = currentCount + 1;

                        cartCountElement.textContent = newCount;
                        const originalText = button.textContent;
                        button.textContent = 'Ditambahkan! +1';
                        button.classList.remove('btn-danger');
                        button.classList.add('btn-warning');

                        setTimeout(() => {
                            button.textContent = originalText;
                            button.classList.remove('btn-danger');
                            button.classList.add('btn-warning');
                        }, 800);
                    });
                });
            }
        });
    </script>
</body>

</html>