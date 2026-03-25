<?php

use App\Models\Category;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

it('creates a product as admin', function (): void {
    $admin = User::query()->create([
        'full_name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => 'password123',
        'role' => 'admin',
    ]);

    $category = Category::query()->create([
        'name' => 'Gaming',
    ]);

    Sanctum::actingAs($admin);

    $response = $this->postJson('/api/products', [
        'name' => 'Mechanical Keyboard',
        'description' => 'RGB keyboard for gaming and productivity.',
        'image_url' => 'https://example.com/keyboard.jpg',
        'price' => 149.99,
        'stock' => 20,
        'category_id' => $category->id,
    ]);

    $response->assertCreated()
        ->assertJsonPath('name', 'Mechanical Keyboard');

    $this->assertDatabaseHas('products', [
        'name' => 'Mechanical Keyboard',
        'category_id' => $category->id,
    ]);
});
