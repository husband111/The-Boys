@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="display-5 text-dark fst-italic">Checkout</h1>
        <p class="text-muted">Review your order and complete the payment.</p>
    </div>

    <div class="row g-4">
        <!-- ORDER SUMMARY -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header border-0 py-3 px-4">
                    <h4 class="text-dark mb-0">🧾Order Summary</h4>
                </div>

                <div class="card-body px-4 pb-4">
                    <table class="table table-borderless align-middle">
                        <thead class="text-black border-bottom">
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($cartItems as $item)
                            <tr class="border-bottom">
                                <td>{{ $item['name'] }}</td>
                                <td>${{ number_format($item['price'], 2) }}</td>
                                <td>{{ $item['quantity'] }}</td>
                                <td class="text-end">${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>

                        <tfoot class="mt-3">
                            <tr>
                                <td colspan="3" class="text-end fs-5">Grand Total:</td>
                                <td class="text-end fs-5 text-primary">${{ number_format($total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- PAYMENT INFORMATION -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3 px-4">
                    <h4 class="text-dark mb-0">Payment Information</h4>
                </div>

                <div class="card-body px-4 pb-4">
                    <form action="{{ route('checkout.store') }}" method="POST" class="needs-validation" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Name on Card</label>
                            <input type="text" class="form-control form-control-lg rounded-3" name="customer_name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Card Number</label>
                            <input type="text" class="form-control form-control-lg rounded-3" name="card_number" maxlength="16" required>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Expiry Date</label>
                                <input type="text" class="form-control form-control-lg rounded-3" name="expiry_date" placeholder="MM/YY" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">CVV</label>
                                <input type="text" class="form-control form-control-lg rounded-3" name="cvv" maxlength="4" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-danger btn-lg w-100 rounded-3 py-2">
                            Place Order
                        </button>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    (function() {
        'use strict'
        const forms = document.querySelectorAll('.needs-validation')

        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })()
</script>
@endsection