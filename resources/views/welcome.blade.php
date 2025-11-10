@extends('layouts.app')

@section('full_width_content')
<div id="heroCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <div class="position-relative d-block w-100 banner-media-container">
                <img src="{{ asset('images/man.jpg') }}" class="d-block w-100 object-fit-cover" alt="Slide 1">
                <div class="carousel-caption d-flex flex-column justify-content-center align-items-start text-white text-shadow p-5">
                    <h1 class="display-3 fs-1">STEP INTO THE FUTURE</h1>
                    <p class="lead">Experience revolutionary comfort and style with our latest collection. Limited stock available.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-danger btn-lg mt-4">SHOP NOW</a>
                </div>
            </div>
        </div>
        <div class="carousel-item">
            <div class="position-relative d-block w-100 banner-media-container">
                <img src="{{ asset('images/card15.jpg') }}" class="d-block w-100 object-fit-cover" alt="Slide 2">
                <div class="carousel-caption d-flex flex-column justify-content-center align-items-start text-white text-shadow p-5">
                    <h1 class="display-3 fs-1">PERFORMANCE MEETS POWER</h1>
                    <p class="lead">Engineered for durability and designed for the demanding pace of modern life. Find your perfect fit.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-danger btn-lg mt-3">SHOP MEN'S</a>
                </div>
            </div>
        </div>
        <div class="carousel-item">
            <div class="position-relative d-block w-100 banner-media-container">
                <img src="{{ asset('images/card10.jpg') }}" class="d-block w-100 object-fit-cover" alt="Slide 3">
                <div class="carousel-caption d-flex flex-column justify-content-center align-items-start text-white text-shadow p-5">
                    <h1 class="display-3 fs-1">ELEVATE YOUR STYLE</h1>
                    <p class="lead">The freshest designs and all-day comfort for every occasion. Discover the season's must-haves.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-danger btn-lg mt-3 px-4">DISCOVER NOW</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="jumbotron text-center p-5 my-4 rounded">
    <h1 class="display-4">Welcome to Our Shoes Shop!</h1>
    <p class="lead">Explore our collection of amazing products and find what you need.</p>
    <a class="btn btn-danger btn-lg" href="{{ route('products.index') }}" role="button">Shop Now</a>
</div>

</section>
<h2 class="text-center my-4 display-4" id="feature">Featured Products</h2>
<div class="container">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="{{ asset('images/card1.jpeg') }}" class="card-img-top" alt="Product 1">
                <div class="card-body">
                    <h5 class="card-title">All Round</h5>
                    <p class="card-text">This product is good for everyone, such as daily activities, school, fashion, etc..</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="{{ asset('images/card2.jpeg') }}" class="card-img-top" alt="Product 2">
                <div class="card-body">
                    <h5 class="card-title">Work</h5>
                    <p class="card-text">These shoes are suitable for sports because the material is flexible, light and easy to wear.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="{{ asset('images/card3.jpeg') }}" class="card-img-top" alt="Product 3">
                <div class="card-body">
                    <h5 class="card-title">Basketball</h5>
                    <p class="card-text">This product is suitable for basketball because of its quality material, comfortable and anti-slip, as well as its modern design.</p>
                </div>
            </div>
        </div>
    </div>

    <section class="py-5 py-md-5" id="about">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-12 text-center">
                    <h2 class="display-4 fw-medium text-dark">Why Choose Us?</h2>
                    <p class="lead text-black">We offer proven solutions and results-driven services, prioritizing quality, effectiveness, and innovation at every step. Every process we implement is designed to deliver real value to our users, from needs analysis and strategic planning to precise implementation. We understand that each client has unique challenges and objectives, so we develop a flexible yet structured approach to ensure each solution optimally addresses these needs.

                        By combining professional experience, the latest technology, and a strong commitment to customer satisfaction, we strive to deliver services that not only solve problems but also drive long-term growth and performance improvement. We believe that the success of a project is measured not only by its completion, but by the positive impact it generates. Therefore, we continuously innovate, improve our work methods, and maintain quality standards to ensure you receive the best possible results from every collaboration with us.</p>
                </div>
            </div>

            <div class="row justify-content-center g-4">
                <div class="col-md-4 col-sm-6">
                    <div class="card h-100 p-4 shadow-lg border-0 transition-300 hover-shadow-lg">
                        <div class="card-body text-center">

                            <div class="icon-wrapper mb-4 text-center">
                                <i class="bi bi-person-lines-fill fs-1 text-danger"></i>
                            </div>

                            <h4 class="card-title text-dark mb-3">Digital Marketing</h4>
                            <p class="card-text text-muted">
                                Innovative and targeted digital marketing strategies to maximize your business reach and conversions.
                            </p>
                            <a href="#" class="text-danger text-decoration-none mt-2 d-inline-block">Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-sm-6">
                    <div class="card h-100 p-4 shadow-lg border-0 transition-300 hover-shadow-lg">
                        <div class="card-body text-center">

                            <div class="icon-wrapper mb-4 text-center">
                                <i class="bi bi-briefcase-fill fs-1 text-danger"></i>
                            </div>

                            <h4 class="card-title text-dark mb-3">Consulting Services</h4>
                            <p class="card-text text-muted">
                                Expert guidance from experienced professionals to solve complex problems and plan for growth.
                            </p>
                            <a href="#" class="text-danger text-decoration-none mt-2 d-inline-block">Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="card h-100 p-4 shadow-lg border-0 transition-300 hover-shadow-lg">
                        <div class="card-body text-center">
                            <div class="icon-wrapper mb-4 text-center">
                                <i class="bi bi-person-raised-hand fs-1 text-danger"></i>
                            </div>

                            <h4 class="card-title text-dark mb-3">Business Solutions</h4>

                            <p class="card-text text-muted">
                                Integrated business solutions tailored to improve your company's operational efficiency and profitability.
                            </p>

                            <a href="#" class="text-danger text-decoration-none mt-2 d-inline-block">Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @push('styles')
    <style>
        /* CSS kustom untuk efek hover yang halus */
        .transition-300 {
            transition: all 0.3s ease-in-out;
        }

        /* Efek angkat saat hover */
        .hover-shadow-lg:hover {
            transform: translateY(-5px);
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important;
            /* Bayangan lebih besar */
        }
    </style>
    @endpush
    <style>
        .banner-media-container {
            height: 600px;
        }

        .banner-media-container video,
        .banner-media-container img {
            height: 100%;
        }

        .carousel-caption {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            padding-left: 10%;
            text-align: left;
        }

        .text-shadow {
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
        }
    </style>
    @endsection