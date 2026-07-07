<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Product;


class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_order(): void
    {
        $product = Product::create([
            'name' => 'Test Product',
            'price' => 10000,
            'stock' => 10,
        ]);

        $response = $this->postJson('/api/orders', [
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 10,
                ]
            ]
        ]);

        $response->assertStatus(201);
    }
}
