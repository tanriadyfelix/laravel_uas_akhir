@extends('layouts.master')

@section('title', 'Add New Product')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2>Edit Product</h2>

            <div class="card-body">
                <form action="{{ route('admin.update', $product->id) }}" method='POST'>
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label @error('name') is-invalid @enderror">Product Name</label>
                        <input type="text" name='name' class='form-control' value='{{ old('name', $product->name) }}' required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="price" class='form-label @error('price') is-invalid @enderror'>Price</label>
                        <input type="number" name='price' class='form-control' value='{{ old('price', $product->price) }}' required>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class='form-label @error('description') is-invalid @enderror'>Description</label>
                        <textarea name="description" class="form-control" rows="4" required>{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div> 

                    <div class="mb-3">
                        <label for="image" class='form-label'>Image URL</label>
                        <input type="url" name='image' class='form-control @error('image') is-invalid @enderror' value='{{ old('image', $product->image) }}'>
                        <small class="text-muted">Leave empty for placeholder</small>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-end gap-4">
                        <a href="{{ route('admin.home') }}" class='btn btn-secondary'>Cancel</a>
                        <button type='submit' class='btn btn-success'>Edit</button>
                    </div>  
                    
                </form>
            </div>
        </div>
    </div>
</div>

@endsection