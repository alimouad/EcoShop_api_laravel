<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;

class UpdateProductStock implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(OrderPlaced $event): void
    {
        $order = $event->order->loadMissing('products');

        DB::transaction(function () use ($order): void {
            foreach ($order->products as $product) {
                $quantity = (int) $product->pivot->quantity;

                if ($product->stock < $quantity) {
                    continue;
                }

                $product->decrement('stock', $quantity);
            }

            $order->update([
                'status' => 'confirmed',
            ]);
        });
    }
}
