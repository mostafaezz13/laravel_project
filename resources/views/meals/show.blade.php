@extends('layouts.frontend')
@section('title', $meal->name)
@section('content')
    <div class="container my-5">
        <div class="row">
            <div class="col-md-6">
                @if($meal->image)
                    <img src="{{ asset('storage/' . $meal->image) }}" class="img-fluid rounded" alt="{{ $meal->name }}">
                @endif
            </div>
            <div class="col-md-6">
                <h2>{{ $meal->name }}</h2>
                <p class="text-muted">Category: {{ $meal->category->name ?? '-' }}</p>
                <p>{{ $meal->description }}</p>
                <h4 class="fw-bold">${{ number_format($meal->price, 2) }}</h4>

                <button class="btn btn-success mt-3">Order Now</button>

                <a href="{{ route('home') }}" class="btn btn-secondary mt-3">Back to Menu</a>
            </div>
        </div>
    </div>
@endsection