<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
        public function index()
    {
        $categories = Category::all();

        $featuredProducts = Product::latest()
            ->take(8)
            ->get();

        return view('home.index', compact(
            'categories',
            'featuredProducts'
        ));
    }
}
