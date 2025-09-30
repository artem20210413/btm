<?php

namespace App\Http\Controllers;

use App\Models\{Category, Product, Post};
class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'categories' => Category::where('is_active', true)->orderBy('position')->get(),
            'products' => Product::latest()->limit(8)->get(),
            'posts' => Post::latest('published_at')->limit(3)->get(),
        ]);
    }
}
