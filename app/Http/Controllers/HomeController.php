<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('is_featured', true)
            ->where('is_available', true)
            ->with('category')
            ->limit(8)
            ->get();

        $categories = Category::with('products')->limit(8)->get();
        $recentOrdersCount = Order::where('created_at', '>=', now()->subDays(7))->count();

        return view('home.index', compact('featuredProducts', 'categories', 'recentOrdersCount'));
    }

    public function about()
    {
        return view('home.about');
    }

    public function contact()
    {
        return view('home.contact');
    }
}
