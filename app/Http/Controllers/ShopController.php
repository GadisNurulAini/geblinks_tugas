<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ShopController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('id')->take(5)->get();

        return view('home', compact('products'));
    }

    public function about()
    {
        $categories = Product::orderBy('id')->pluck('category')->unique()->values();

        return view('about', compact('categories'));
    }

    public function products()
    {
        $products = Product::orderBy('id')->paginate(5);

        return view('products', compact('products'));
    }
}