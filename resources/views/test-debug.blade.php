@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="alert alert-success">
        <h2>✅ Test Page - Layout is Working!</h2>
        <p>If you see the red debug bar at the top, the layout is loading correctly.</p>
        <hr>
        <p><strong>Current Status:</strong></p>
        @auth
            <p class="text-success">✓ You are logged in as: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})</p>
        @else
            <p class="text-danger">✗ You are NOT logged in</p>
            <p>Login/Register buttons should appear at the top right.</p>
        @endauth
    </div>
</div>
@endsection