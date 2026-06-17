<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockMovement;

class StockController extends Controller
{
    public function index()
    {
        $products = Product::all();

        $movements = StockMovement::with('product')
            ->latest()
            ->paginate(10);

        return view(
            'stock.index',
            compact('products', 'movements')
        );
    }

    public function stockIn(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail(
            $request->product_id
        );

        $product->increment(
            'quantity',
            $request->quantity
        );

        StockMovement::create([
            'product_id' => $product->id,
            'type' => 'in',
            'quantity' => $request->quantity
        ]);

        return back()
            ->with('success', 'Stock Added');
    }

    public function stockOut(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail(
            $request->product_id
        );

        if (
            $product->quantity <
            $request->quantity
        ) {

            return back()
                ->with(
                    'error',
                    'Insufficient Stock'
                );
        }

        $product->decrement(
            'quantity',
            $request->quantity
        );

        StockMovement::create([
            'product_id' => $product->id,
            'type' => 'out',
            'quantity' => $request->quantity
        ]);

        return back()
            ->with(
                'success',
                'Stock Removed'
            );
    }
}
