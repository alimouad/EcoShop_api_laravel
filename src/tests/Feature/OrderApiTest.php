<?php

use App\Events\OrderPlaced;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Event;
use Laravel\Sanctum\Sanctum;

it('creates an order from cart items', function (): void {
    Event::fake([OrderPlaced::class]);

    $user = User::query()->create([
        'full_name' => 'Buyer',
        'email' => 'buyer@example.com',
        'password' => 'password123',
        'role' => 'customer',
    ]);

    $category = Category::query()->create([
        'name' => 'Audio',
    ]);

    $product = Product::query()->create([
        'name' => 'Bluetooth Speaker',
        'description' => 'Portable speaker',
        'image_url' => 'https://example.com/speaker.jpg',
        'price' => 89.50,
        'stock' => 15,
        'category_id' => $category->id,
    ]);

    Cart::query()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/orders');

    $response->assertCreated()
        ->assertJsonPath('message', 'Order placed successfully.');

    $this->assertDatabaseCount('orders', 1);
    $this->assertDatabaseCount('order_items', 1);
    $this->assertDatabaseCount('carts', 0);

    $order = Order::query()->first();

    expect((float) $order->total_amount)->toBe(179.0);

    Event::assertDispatched(OrderPlaced::class);
});
