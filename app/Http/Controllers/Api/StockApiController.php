<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockMovement;

class StockApiController extends Controller
{
    public function stockIn(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::find(
            $request->product_id
        );

        if (!$product) {
            return response()->json([
                'message' => 'Product not found or has been deleted'
            ], 404);
        }

        $product->increment(
            'quantity',
            $request->quantity
        );

        StockMovement::create([
            'product_id' => $product->id,
            'type' => 'in',
            'quantity' => $request->quantity
        ]);

        return response()->json([
            'message' => 'Stock Added'
        ]);
    }

    public function stockOut(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::find(
            $request->product_id
        );

        if (!$product) {
            return response()->json([
                'message' => 'Product not found or has been deleted'
            ], 404);
        }

        if (
            $product->quantity <
            $request->quantity
        ) {
            return response()->json([
                'message' => 'Insufficient Stock'
            ], 422);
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

        return response()->json([
            'message' => 'Stock Removed'
        ]);
    }
}
