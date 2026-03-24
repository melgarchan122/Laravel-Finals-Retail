@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<h1>Shopping Cart</h1>

@if($cart && $cart->items->count() > 0)
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart->items as $item)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                @if($item->product->image)
                                    <img src="{{ asset('storage/' . $item->product->image) }}" class="cart-item-image me-3" alt="{{ $item->product->name }}">
                                @else
                                    <img src="https://via.placeholder.com/80x80?text=No+Image" class="cart-item-image me-3" alt="No image">
                                @endif
                                <div>
                                    <strong>{{ $item->product->name }}</strong><br>
                                    <small class="text-muted">Stock: {{ $item->product->stock }}</small>
                                </div>
                            </div>
                        </td>
                        <td>₱{{ number_format($item->price, 2) }}</td>
                        <td>
                            <form action="{{ route('cart.update', $item) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" 
                                       min="1" max="{{ $item->product->stock }}" 
                                       class="form-control" style="width: 80px;" onchange="this.form.submit()">
                            </form>
                        </td>
                        <td>₱{{ number_format($item->price * $item->quantity, 2) }}</td>
                        <td>
                            <form action="{{ route('cart.remove', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Remove this item?')">
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Total:</th>
                    <th colspan="2">₱{{ number_format($cart->total, 2) }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
    
    <div class="d-flex justify-content-between">
        <a href="{{ route('shop') }}" class="btn btn-secondary">Continue Shopping</a>
        <a href="{{ route('checkout.index') }}" class="btn btn-success">Proceed to Checkout</a>
    </div>
@else
    <div class="alert alert-info">
        Your cart is empty. <a href="{{ route('shop') }}">Start shopping</a>
    </div>
@endif
@endsection