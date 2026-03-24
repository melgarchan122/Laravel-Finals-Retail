@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>My Orders</h1>
</div>

@if($orders->count() > 0)
    <div class="row">
        @foreach($orders as $order)
            <div class="col-md-12 mb-4">
                <div class="card">
                    <div class="card-header bg-light">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <strong>Order #:</strong> {{ $order->order_number }}
                            </div>
                            <div class="col-md-3">
                                <strong>Date:</strong> {{ $order->created_at->format('M d, Y h:i A') }}
                            </div>
                            <div class="col-md-3">
                                <strong>Total:</strong> ₱{{ number_format($order->total_amount, 2) }}
                            </div>
                            <div class="col-md-3">
                                <strong>Status:</strong>
                                @if($order->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($order->status == 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @else
                                    <span class="badge bg-danger">Cancelled</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <h6>Order Items:</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td>{{ $item->product->name }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>₱{{ number_format($item->price, 2) }}</td>
                                            <td>₱{{ number_format($item->price * $item->quantity, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-end">Total:</th>
                                        <th>₱{{ number_format($order->total_amount, 2) }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        
                        <div class="mt-3">
                            <button class="btn btn-info btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#details{{ $order->id }}">
                                Show Details
                            </button>
                        </div>
                        
                        <div class="collapse mt-3" id="details{{ $order->id }}">
                            <div class="card card-body bg-light">
                                <h6>Shipping Information:</h6>
                                <p class="mb-1"><strong>Address:</strong> {{ $order->shipping_address }}</p>
                                <p class="mb-1"><strong>Contact:</strong> {{ $order->contact_number }}</p>
                                @if($order->notes)
                                    <p class="mb-1"><strong>Notes:</strong> {{ $order->notes }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> You haven't placed any orders yet.
        <a href="{{ route('shop') }}" class="alert-link">Start shopping now!</a>
    </div>
@endif
@endsection