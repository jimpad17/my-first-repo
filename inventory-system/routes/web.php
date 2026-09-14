<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $totalProducts = Product::count();
        $lowStock = Product::whereColumn('quantity', '<=', 'reorder_level')->count();
        $outOfStock = Product::where('quantity', '=', 0)->count();
        $totalInventoryValue = Product::sum(\Illuminate\Support\Facades\DB::raw('quantity * unit_price'));
        $recentProducts = Product::latest()->take(5)->get();

        return view('dashboard', compact('totalProducts', 'lowStock', 'outOfStock', 'totalInventoryValue', 'recentProducts'));
    })->name('dashboard');

    Route::resource('products', ProductController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';