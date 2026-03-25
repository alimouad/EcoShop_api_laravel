<?php

namespace App\Http\Controllers;

use App\Events\OrderPlaced;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Order::query()->with(['user', 'products']);

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        return response()->json($query->latest()->paginate(12));
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $cartItems = Cart::query()
            ->with('product')
            ->where('user_id', $user->id)
            ->get();

        abort_if($cartItems->isEmpty(), 422, 'Cart is empty.');

        $order = DB::transaction(function () use ($cartItems, $user) {
            $totalAmount = $cartItems->sum(fn (Cart $item) => (float) $item->product->price * $item->quantity);

            $order = Order::query()->create([
                'user_id' => $user->id,
                'status' => 'pending',
                'total_amount' => $totalAmount,
            ]);

            $attachData = $cartItems->mapWithKeys(fn (Cart $item) => [
                $item->product_id => [
                    'quantity' => $item->quantity,
                    'unit_price' => (float) $item->product->price,
                ],
            ])->toArray();

            $order->products()->attach($attachData);

            Cart::query()->where('user_id', $user->id)->delete();

            return $order->fresh(['user', 'products']);
        });

        OrderPlaced::dispatch($order);

        return response()->json([
            'message' => 'Order placed successfully.',
            'order' => $order,
        ], 201);
    }
}
