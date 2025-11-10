@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        {{-- BAGIAN GAMBAR --}}
        <div class="col-md-6 mb-4">
            <img
                src="{{ asset('images/' . $product->image) }}"
                class="img-fluid rounded shadow-sm w-100"
                alt="{{ $product->name }}"
                style="max-height: 400px; object-fit: cover;">
        </div>

        {{-- BAGIAN DETAIL PRODUK --}}
        <div class="col-md-6">

            <h1 class="fw-bold">{{ $product->name }}</h1>
            <p class="h3 text-primary fw-bold mb-3">${{ number_format($product->price, 2) }}</p>

            <p class="text-muted">{{ $product->description }}</p>

            {{-- KATEGORI PRODUK --}}
            @if($product->category)
            <p class="mt-2">
                <strong>Category:</strong> {{ $product->category->name }}
            </p>
            @endif

            @if($product->sizes)
            @php
                $sizes = array_map('trim', explode(',', $product->sizes));
            @endphp

            <div class="mt-4">
                <h5 class="fw-semibold mb-2">Pilih Ukuran:</h5>

                <div class="d-flex gap-2 flex-wrap">
                    @foreach($sizes as $size)
                    <label class="btn btn-outline-secondary size-btn" style="min-width: 60px; text-align:center;">
                        <input type="radio" name="size_option" value="{{ $size }}" class="d-none size-option">
                        {{ $size }}
                    </label>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- FORM ADD TO CART --}}
            <form action="{{ route('cart.add', $product) }}" method="POST" class="mt-4">
                @csrf
                <input type="hidden" name="size" id="selected-size">

                <button type="submit" class="btn btn-primary btn-lg px-4">
                    <i class="fas fa-cart-plus me-1"></i> Add to Cart
                </button>
            </form>
            <p id="size-warning" class="text-danger mt-2" style="display:none;">
                * Please select the size first.
            </p>

        </div>
    </div>
</div>

{{-- SCRIPT UNTUK MEMILIH UKURAN --}}
<script>
    const sizeButtons = document.querySelectorAll('.size-option');
    const sizeInput = document.getElementById('selected-size');
    const warning = document.getElementById('size-warning');

    sizeButtons.forEach(btn => {
        btn.addEventListener('change', function() {
            sizeInput.value = this.value;
            warning.style.display = 'none';

            document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('btn-primary'));
            this.parentElement.classList.add('btn-primary');
        });
    });

    document.querySelector('form').addEventListener('submit', function(e) {
        if (sizeInput.value === '') {
            e.preventDefault();
            warning.style.display = 'block';
        }
    });
</script>

@endsection