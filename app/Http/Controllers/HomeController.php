<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    public function index(Request $request)
    {
       $mainProducts = Product::where('status', 'Active')
        ->whereHas('category', function ($query) {
            $query->where('name', 'Mens');
        })
        ->inRandomOrder()
        ->limit(4)
        ->get();

        // dd(session()->all());
        // session()->forget('cart');

        return view('home', compact('mainProducts'));
    }
}
