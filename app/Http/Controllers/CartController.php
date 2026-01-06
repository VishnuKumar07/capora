<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $product = Product::findOrFail($request->product_id);

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty'] += 1;
        } else {
            $cart[$product->id] = [
                'id'    => $product->id,
                'name'  => $product->name,
                'price' => $product->price,
                'mrp' => $product->mrp,
                'qty'   => 1,
                'size'  => 'S',
                'image' => $product->thumbnail,
                'label' => $product->label,
                'discount_status' => $product->discount_status,
                'discount_type' => $product->discount_type,
                'discount_value' => $product->discount_value,
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'status' => true,
            'count'  => count($cart),
            'message'=> 'Product added to cart'
        ]);
    }

    public function mini()
    {
        $cart = session('cart', []);
        return view('partials.mini-cart', compact('cart'));
    }

    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);
        $id = $request->product_id;

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return response()->json([
            'status' => true,
            'count'  => count($cart)
        ]);
    }

    public function update(Request $request)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$request->product_id])) {
            $cart[$request->product_id]['size'] = $request->size;
            $cart[$request->product_id]['qty']  = $request->qty;
        }

        session()->put('cart', $cart);

        return response()->json(['status' => true]);
    }



}
