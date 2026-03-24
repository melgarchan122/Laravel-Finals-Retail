@extends('layouts.app')

@section('title', 'Order Confirmation')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">Order Placed Successfully!</h4>
            </div>
            <div class="card-body text-center">
                <i class="fas fa-check-circle text-success" style="font-size: 64px;"></i>
                <h3 class="mt-3">Thank you for your order!</h3>
                <p>Your order number is: <strong>{{ $order->order_number }}</strong></p>
                <p>Total amount: <strong class="text-primary">₱{{ number_format($order->total_amount, 2) }}</strong></p>
                
                <div class="mt-4">
                    <a href="{{ route('my.orders') }}" class="btn btn-primary">View My Orders</a>
                    <a href="{{ route('shop') }}" class="btn btn-secondary">Continue Shopping</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection