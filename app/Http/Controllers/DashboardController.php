<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\StockTransaction;

class DashboardController extends Controller
{
    public function index()
{
    $totalProducts = Product::count();

    $totalCategories = Category::count();

    $totalSuppliers = Supplier::count();

    $totalStock = Product::sum('stock');

    $lowStock = Product::whereColumn('stock', '<=', 'minimum_stock')
        ->count();

    $recentTransactions = StockTransaction::with('product')
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'totalProducts',
        'totalCategories',
        'totalSuppliers',
        'totalStock',
        'lowStock',
        'recentTransactions'
    ));
}
}
