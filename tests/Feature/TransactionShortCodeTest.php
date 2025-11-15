<?php

use App\Models\Transaction;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\TransactionStatus;

it('generates a unique short code when creating a transaction', function () {
    $user = User::factory()->create();
    $category = Category::first() ?: Category::create(['name' => 'Test Category']);
    $product = Product::create([
        'category_id' => $category->id,
        'title' => 'Test Product',
        'condition' => 'new',
        'price' => 100.00,
        'type' => 'product',
    ]);

    $transaction = Transaction::create([
        'buyer_id' => $user->id,
        'seller_id' => $user->id,
        'product_id' => $product->id,
        'created_by_user_id' => $user->id,
        'type' => 'private',
        'transaction_type' => 'product',
        'status' => TransactionStatus::PENDING->value,
    ]);

    expect($transaction->short_code)
        ->not->toBeNull()
        ->toBeString()
        ->toHaveLength(7);
});

it('generates unique short codes for different transactions', function () {
    $user = User::factory()->create();
    $category = Category::first() ?: Category::create(['name' => 'Test Category']);
    $product = Product::create([
        'category_id' => $category->id,
        'title' => 'Test Product',
        'condition' => 'new',
        'price' => 100.00,
        'type' => 'product',
    ]);

    $transaction1 = Transaction::create([
        'buyer_id' => $user->id,
        'seller_id' => $user->id,
        'product_id' => $product->id,
        'created_by_user_id' => $user->id,
        'type' => 'private',
        'transaction_type' => 'product',
        'status' => TransactionStatus::PENDING->value,
    ]);

    $transaction2 = Transaction::create([
        'buyer_id' => $user->id,
        'seller_id' => $user->id,
        'product_id' => $product->id,
        'created_by_user_id' => $user->id,
        'type' => 'private',
        'transaction_type' => 'product',
        'status' => TransactionStatus::PENDING->value,
    ]);

    expect($transaction1->short_code)
        ->not->toBe($transaction2->short_code);
});

it('redirects to transaction page when accessing short link', function () {
    $user = User::factory()->create();
    $category = Category::first() ?: Category::create(['name' => 'Test Category']);
    $product = Product::create([
        'category_id' => $category->id,
        'title' => 'Test Product',
        'condition' => 'new',
        'price' => 100.00,
        'type' => 'product',
    ]);

    $transaction = Transaction::create([
        'buyer_id' => $user->id,
        'seller_id' => $user->id,
        'product_id' => $product->id,
        'created_by_user_id' => $user->id,
        'type' => 'private',
        'transaction_type' => 'product',
        'status' => TransactionStatus::PENDING->value,
    ]);

    $response = $this->actingAs($user)->get("/t/{$transaction->short_code}");

    $response->assertRedirect(route('transaction.show', $transaction->reference_code));
});

it('returns 404 when short code does not exist', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/t/nonexistent');

    $response->assertNotFound();
});

it('short code contains only base62 characters', function () {
    $user = User::factory()->create();
    $category = Category::first() ?: Category::create(['name' => 'Test Category']);
    $product = Product::create([
        'category_id' => $category->id,
        'title' => 'Test Product',
        'condition' => 'new',
        'price' => 100.00,
        'type' => 'product',
    ]);

    $transaction = Transaction::create([
        'buyer_id' => $user->id,
        'seller_id' => $user->id,
        'product_id' => $product->id,
        'created_by_user_id' => $user->id,
        'type' => 'private',
        'transaction_type' => 'product',
        'status' => TransactionStatus::PENDING->value,
    ]);

    // Base62: 0-9, a-z, A-Z
    expect($transaction->short_code)
        ->toMatch('/^[0-9a-zA-Z]+$/');
});

