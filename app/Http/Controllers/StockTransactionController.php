<?php

namespace App\Http\Controllers;

use App\Models\StockTransaction;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockTransactionController extends Controller
{
    public function index()
    {
        $transactions = StockTransaction::with('product')
            ->latest()
            ->get();

        return view('stock_transactions.index', compact('transactions'));
    }

    public function create()
    {
        $products = Product::all();

        return view('stock_transactions.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::where('id', $validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($validated['type'] === 'out') {
                if ($product->stock < $validated['quantity']) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'quantity' => 'Stok tidak mencukupi.',
                    ]);
                }

                $product->decrement('stock', $validated['quantity']);
            } else {
                $product->increment('stock', $validated['quantity']);
            }

            StockTransaction::create($validated);
        });

        return redirect()->route('stock-transactions.index')
            ->with('success', 'Transaksi stok berhasil disimpan.');
    }
}
