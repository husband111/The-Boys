@extends('layouts.app')

@section('content')
<div class="container py-5">
    <header class="mb-5 border-bottom pb-3">
        <h1 class="display-5 text-dark d-flex align-items-center">
            <i class="fas fa-shopping-basket me-3 text-danger"></i> Your Shopping Cart
        </h1>
    </header>

    @if(count($cartItems) > 0)
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive d-none d-md-block">
                        <table class="table table-borderless align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th scope="col" class="py-3 ps-4">Produk</th>
                                    <th scope="col" style="width: 15%">Price</th>
                                    <th scope="col" style="width: 15%">Kuantitas</th>
                                    <th scope="col" style="width: 15%">Total</th>
                                    <th scope="col" style="width: 10%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                <tr class="border-bottom">
                                    <td class="py-3 ps-4">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('images/'. $item['image'])}}" width="100" height="150" class="me-3 rounded-3 border" alt="{{ $item['name'] }}">
                                            <div>
                                                <h6 class="mb-0 fw-bold">{{ $item['name'] }}</h6>
                                                <small class="text-muted">ID: {{ $item['product_id'] }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-semibold">Rp.{{ number_format($item['price'], 2) }}</span>
                                    </td>
                                    <td>
                                        <form action="{{ route('cart.update', $item['product_id']) }}" method="POST">
                                            @csrf
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1"
                                                class="form-control form-control-sm text-center"
                                                style="width: 70px;"
                                                onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-danger">Rp.{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                    </td>
                                    <td>
                                        <form action="{{ route('cart.remove', $item['product_id']) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-danger" title="Hapus Item">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-md-none p-3">
                        @foreach($cartItems as $item)
                        <div class="d-flex align-items-start border-bottom py-3">
                            <img src="{{ asset('images/'. $item['image'])}}" width="60" height="60" class="me-3 rounded-3 border" alt="{{ $item['name'] }}">
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold">{{ $item['name'] }}</h6>
                                <p class="mb-1 small text-muted">Harga: ${{ number_format($item['price'], 2) }}</p>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <form action="{{ route('cart.update', $item['product_id']) }}" method="POST" class="d-flex align-items-center">
                                        @csrf
                                        <label class="me-2 small">Qty:</label>
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1"
                                            class="form-control form-control-sm text-center"
                                            style="width: 55px;"
                                            onchange="this.form.submit()">
                                    </form>
                                    <span class="fw-bold text-danger">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                    <form action="{{ route('cart.remove', $item['product_id']) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger ms-2" title="Hapus Item">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('products.index') }}" class="btn btn-outline-danger rounded-pill px-4">
                    <i class="fas fa-arrow-left me-2"></i> Continue Shopping
                </a>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-lg border-0 bg-light sticky-top" style="top: 20px;">
                <div class="card-header bg-danger text-white fw-bold py-3">
                    <h5 class="mb-0"><i class="fas fa-file-invoice-dollar me-2"></i>Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal Item</span>
                        <span>Rp.{{ number_format($total, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4 border-bottom pb-3">
                        <span>Delivery</span>
                        <span class="text-success">Free</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">Total payment</h4>
                        <h3 class="mb-0 text-danger">Rp.{{ number_format($total, 2) }}</h3>
                    </div>

                    {{-- Tombol Checkout Utama --}}
                    <a href="{{ route('checkout.index') }}" class="btn btn-danger btn-lg w-100 rounded-pill py-3">
                        <i class="bi bi-credit-card me-2"></i> Proceed to Payment
                    </a>
                </div>
            </div>
        </div>
    </div>

    @else
    <div class="row">
        <div class="col-12">
            <div class="alert alert-danger py-4 text-center border-1 shadow-sm">
                <i class="fas fa-box-open fa-2x d-block mb-3"></i>
                <h4 class="alert-heading">Your Cart is Empty</h4>
                <p>It looks like you haven't added anything yet. Let's start shopping!</p>
                <a href="{{ route('products.index') }}" class="btn btn-danger mt-3 btn-lg px-4 rounded-pill">
                    <i class="fas fa-shopping-bag me-2"></i> Start Shopping Now
                </a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection