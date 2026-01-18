@extends('layouts.master')

@section('title', 'Admin Homepage')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center">
        <h2 class=mb-4>Product - Admin Page</h2>

        <a href="{{ route('admin.create') }}" class='btn btn-success'>
            Add New Product
        </a>
    </div>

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
                    <a href="{{ route('admin.edit', $product->id) }}" class='btn btn-warning'>Edit</a>
                    <form action="{{ route('admin.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">
                            Delete
                        </button>
                    </form>
                </div>
                </div>
            </div>            
        @endforeach
    </div>
</div>
@endsection