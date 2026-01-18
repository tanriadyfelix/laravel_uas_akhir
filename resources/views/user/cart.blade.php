@extends('layouts.master')

@section('title', "Cart")

@section('content')

<div class="container">
    <h2 class="mb-4">Your Cart: </h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($carts->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($carts as $cart)
                    <tr>
                        <td>{{ $cart->product->name }}</td>
                        <td>Rp {{ number_format($cart->product->price, 0, ',','.') }}</td>
                        <td>
                            <form action="{{ route('cart.update', $cart->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value={{ $cart->quantity }} min="1" class="form-control d-inline w-25">
                                <button class="btn btn-sm btn-warning">Update</button>
                            </form>
                        </td>
                        <td>
                            Rp {{ number_format($cart->product->price * $cart->quantity, 0, ',','.') }}
                        </td>
                        <td>
                            <form action="{{ route('cart.destroy', $cart->id) }}" method="POST" onsubmit="return confirm('Confirm Delete? ')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete Item</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <th colspan="3" class='text-end'>Total: </th>
                    <th colspan="2">Rp {{ number_format($total, 0, ',','.') }}</th>
                </tr>
            </tbody>
        </table>

        <div class="text-end">
            <form action="{{ route('cart.checkout') }}" method="POST">
                @csrf
                <button class='btn btn-success btn-lg'>
                    Checkout
                </button>
            </form>
        </div>
    @else
        <p>Your cart is empty.</p>
        <button class='btn btn-success btn-lg'>
            <a href="{{ route('user.home') }}" class='text-dark'>Home</a>
        </button>  
    @endif

</div>

@endsection