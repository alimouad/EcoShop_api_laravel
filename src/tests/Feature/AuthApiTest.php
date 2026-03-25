<?php

use App\Models\User;
use Laravel\Sanctum\Sanctum;

it('registers a user', function (): void {
    $response = $this->postJson('/api/register', [
        'full_name' => 'Mouad Test',
        'email' => 'mouad@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertCreated()
        ->assertJsonStructure([
            'message',
            'token',
            'user' => ['id', 'full_name', 'email'],
        ]);

    $this->assertDatabaseHas('users', [
        'email' => 'mouad@example.com',
    ]);
});

it('logs in a user', function (): void {
    User::query()->create([
        'full_name' => 'Mouad',
        'email' => 'login@example.com',
        'password' => 'password123',
        'role' => 'customer',
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'login@example.com',
        'password' => 'password123',
    ]);

    $response->assertOk()
        ->assertJsonStructure(['token', 'user']);
});

it('protects profile route', function (): void {
    $this->getJson('/api/profile')->assertUnauthorized();

    $user = User::query()->create([
        'full_name' => 'Auth User',
        'email' => 'auth@example.com',
        'password' => 'password123',
        'role' => 'customer',
    ]);

    Sanctum::actingAs($user);

    $this->getJson('/api/profile')
        ->assertOk()
        ->assertJsonPath('user.email', 'auth@example.com');
});
