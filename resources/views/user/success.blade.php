@extends('layouts.master')

@section('title', 'Success')

@section('content')

<div class="container">
    <div class="alert alert-success">
        <h4 class="alert-heading">Purchase Successful!</h4>
        <p>Your transaction has been completed successfully. Thank you for shopping with us!</p>
        <hr>
        <a href="{{ route('user.home') }}" class="btn btn-primary">Continue Shopping</a>
    </div>
</div>

@endsection