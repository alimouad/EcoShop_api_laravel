<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $items = Cart::query()
            ->with('product.category')
            ->where('user_id', $request->user()->id)
            ->get();

        $total = $items->sum(fn (Cart $item) => (float) $item->product->price * $item->quantity);

        return response()->json([
            'items' => $items,
            'total_amount' => number_format($total, 2, '.', ''),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::query()->findOrFail($validated['product_id']);
        abort_if($product->stock < $validated['quantity'], 422, 'Not enough stock available.');

        $item = Cart::query()->firstOrNew([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
        ]);

        $item->quantity = ($item->exists ? $item->quantity : 0) + $validated['quantity'];
        abort_if($item->quantity > $product->stock, 422, 'Requested quantity exceeds available stock.');

        $item->save();

        return response()->json($item->load('product.category'), 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $item = Cart::query()
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        abort_if($item->product->stock < $validated['quantity'], 422, 'Requested quantity exceeds available stock.');

        $item->update([
            'quantity' => $validated['quantity'],
        ]);

        return response()->json($item->fresh()->load('product.category'));
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $item = Cart::query()
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        $item->delete();

        return response()->json([
            'message' => 'Cart item removed.',
        ]);
    }
}
