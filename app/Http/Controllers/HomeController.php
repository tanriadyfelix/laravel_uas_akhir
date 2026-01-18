<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    //
    public function index() {
        $products = Product::all();
        return view('user.home', compact('products'));
    }

    public function success() {
        return view('user.success');
    }
}
