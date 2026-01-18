<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;

class CartController extends Controller
{
    public function index() {
        $carts = Cart::where('user_id', auth()->id())->with('product')->get();

        $total = $carts->sum(function($cart) {
            return $cart->product->price * $cart->quantity;
        });

        return view('user.cart', compact('carts', 'total'));
    }

    // tambah produk ke cart
    public function add(Request $request, $productId) {
        $cart = Cart::where('user_id', auth()->id())->where('product_id', $productId)->first();

        if($cart) {
            $cart->quantity += 1;
            $cart->save();
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $productId,
                'quantity' => 1,
            ]);
        }

        return redirect()->back()->with('success', "Item added to cart.");
    }

    // update quantity item di cart
    public function update(Request $request, $id) {
        $cart = Cart::where('user_id', auth()->id())->findOrFail($id);

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart->quantity = $request->quantity;
        $cart->save();

        return redirect()->back()->with('success', "Cart Updated.");
    }

    // hapus item di cart
    public function destroy($id) {
        $cart = Cart::where('user_id', auth()->id())->findOrFail($id);
        $cart->delete();

        return redirect()->back()->with('success', "Item deleted.");
    }

    // checkout
    public function checkout() {
        Cart::where('user_id', auth()->id())->delete();
        return redirect()->route('success');
    }
}
