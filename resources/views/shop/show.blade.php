@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="row">
    <div class="col-md-6">
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}">
        @else
            <img src="https://via.placeholder.com/500x500?text=No+Image" class="img-fluid rounded" alt="No image">
        @endif
    </div>
    <div class="col-md-6">
        <h1>{{ $product->name }}</h1>
        <p class="text-muted">Category: <a href="{{ route('category.products', $product->category) }}">{{ $product->category->name }}</a></p>
        <h3 class="text-primary">₱{{ number_format($product->price, 2) }}</h3>
        <p class="mt-3">{{ $product->description }}</p>
        <p><strong>Stock Available:</strong> {{ $product->stock }} units</p>
        
        @auth
            @if($product->stock > 0)
                <form action="{{ route('cart.add', $product) }}" method="POST" class="mt-3">
                    @csrf
                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="quantity" class="col-form-label">Quantity:</label>
                        </div>
                        <div class="col-auto">
                            <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" max="{{ $product->stock }}">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary btn-lg">Add to Cart</button>
                        </div>
                    </div>
                </form>
            @else
                <button class="btn btn-secondary btn-lg mt-3" disabled>Out of Stock</button>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg mt-3">Login to Purchase</a>
        @endauth
        
        <a href="{{ route('shop') }}" class="btn btn-link mt-3">← Back to Shop</a>
    </div>
</div>
@endsection