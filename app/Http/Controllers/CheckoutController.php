<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('home');
        }

        foreach ($cart as $item) {
            if (empty($item['size']) || empty($item['qty'])) {
                return redirect()->back()->with('cart_error', 'Please select size for all products');

            }
        }

        return view('checkout.index', compact('cart'));
    }

}
