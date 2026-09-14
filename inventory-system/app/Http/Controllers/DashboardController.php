<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $lowStock = Product::whereColumn('quantity', '<=', 'reorder_level')->count();
        $outOfStock = Product::where('quantity', '=', 0)->count();
        $totalValue = Product::sum(\DB::raw('quantity * unit_price'));
        $recentProducts = Product::latest()->take(5)->get();

        return view('dashboard', compact('totalProducts', 'lowStock', 'outOfStock', 'totalValue', 'recentProducts'));
    }
}