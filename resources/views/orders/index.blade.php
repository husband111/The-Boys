@extends('layouts.app')

@section('content')
<div class="container py-5">

    <!-- TITLE -->
    <div class="text-center mb-4">
        <h1 class="fst-italic" style="font-weight: normal;">My Orders</h1>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">

            @if($orders->count() > 0)

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <table class="table table-borderless align-middle">
                        <thead>
                            <tr class="border-bottom">
                                <th style="font-weight: normal; color:#666;">Order</th>
                                <th style="font-weight: normal; color:#666;">Date</th>
                                <th style="font-weight: normal; color:#666;">Total</th>
                                <th style="font-weight: normal; color:#666;">Status</th>
                                <th style="font-weight: normal; color:#666;" class="text-end">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($orders as $order)
                            <tr class="table-row-hover border-bottom">
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->created_at->format('M d, Y') }}</td>
                                <td>${{ number_format($order->total, 2) }}</td>

                                <td>
                                    <span class="badge rounded-pill px-3 py-2"
                                        style="font-weight: normal; 
                                        background-color: {{ $order->status == 'completed' ? '#e6f4ea' : '#fff4d9' }}; 
                                        color: {{ $order->status == 'completed' ? '#2b7a3d' : '#c99708' }};">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('orders.show', $order) }}"
                                        class="btn btn-sm rounded-pill px-3"
                                        style="font-weight: normal; background:#eef5ff; color:#3164d8; border:none;">
                                        View
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>

                    </table>

                    <div class="mt-3">
                        {{ $orders->links() }}
                    </div>

                </div>
            </div>

            @else

            <div class="alert alert-info text-center rounded-4 py-4" style="font-weight: normal;">
                You haven't placed any orders yet.
                <a href="{{ route('products.index') }}" class="text-decoration-none">Browse our products</a>.
            </div>

            @endif
        </div>
    </div>
</div>


<style>
    .table-row-hover:hover {
        background-color: #fafafa;
        transition: 0.2s ease;
    }
</style>

@endsection