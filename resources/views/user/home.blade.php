@extends('layouts.master')

@section('title', 'User Homepage')

@section('content')

<div class="container">
    <h2 class=mb-4>Product</h2>

    @if(session('success'))
        <div id="success-alert" class="alert alert-success fade show" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        @foreach ($products as $product) 
            <div class="col-md-4 mb-4">
                <div class="card" style="width: 18rem;">
                <img src="{{ $product->image }}" class="card-img-top" alt="{{ $product->name }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text">{{ $product->description }}</p>
                    <p class="card-text"><strong>Rp {{ number_format($product->price, 0, ',','.') }}</strong></p>
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-primary">
                            Buy
                        </button>
                    </form>
                </div>
                </div>
            </div>            
        @endforeach
    </div>
</div>
@endsection