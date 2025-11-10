@extends('layouts.app')

@section('content')
<div class="container py-5">
    <header class="mb-5 text-center">
        <h1 class="display-4 text-dark mb-3">Explore Our Products 🛍️</h1>
        <p class="lead text-black">Discover the best selection we have to offer. Shop with ease!</p>
    </header>

    <div class="row">
        @foreach($products as $product)
        <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="card product-card h-100 shadow-sm border-0 transition-300">
                <div class="product-image-container overflow-hidden">
                    <img src="{{ asset('images/' . $product->image) }}" class="card-img-top img-fluid product-image" alt="{{ $product->name }}">
                </div>

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-truncate mb-1">{{ $product->name }}</h5>
                    <p class="text-danger h4 fw-bolder mb-3">Rp.{{ number_format($product->price, 2) }}</p>

                    <p class="card-text text-muted small mb-3">{{ Str::limit($product->description, 70) }}</p>

                    <div class="mt-auto d-grid gap-2">
                        <a href="{{ route('products.show', $product) }}" class="btn btn-outline-danger btn-sm rounded-pill">
                            <i class="fas fa-eye me-1"></i> Detail
                        </a>
                        @guest
                        <a href="{{ route('login') }}" class="btn btn-danger w-100 rounded-pill">
                            Add To Cart
                        </a>
                        @endguest

                        @auth
                        <form action="{{ route('cart.add', $product) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100 rounded-pill">
                                <i class="fas fa-plus me-1"></i> Add To Cart
                            </button>
                        </form>
                        @endauth

                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

@push('styles')
<style>
    .product-card {
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }

    .product-image-container {
        width: 100%;
        height: 220px;
        overflow: hidden;
        border-radius: 10px;
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    .card-footer {
        border-top: none;
    }

    .btn-warning {
        background-color: #ffc107;
        border-color: #ffc107;
        color: #212529;
        /* Teks hitam */
    }

    .btn-warning:hover {
        background-color: #e0a800;
        border-color: #e0a800;
        color: #212529;
    }
</style>
@endpush