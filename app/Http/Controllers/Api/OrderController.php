<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\InsufficientStockException;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request)
    {
        $validated = $request->validated();
        try {
            $order = DB::transaction(function () use ($validated) {

                $totalPrice = 0;

                $order = Order::create([
                    'total_price' => 0,
                ]);
                $sortedItems = collect($validated['items'])->sortBy('product_id')->values();
                foreach ($sortedItems as $item) {

                    $product = Product::where('id', $item['product_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($product->stock < $item['quantity']) {
                        throw new InsufficientStockException($product->name, $product->stock);
                    }

                    $product->decrement('stock', $item['quantity']);

                    $subtotal = $product->price * $item['quantity'];

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $item['quantity'],
                        'price' => $product->price,
                    ]);

                    $totalPrice += $subtotal;
                }

                $order->update([
                    'total_price' => $totalPrice,
                ]);

                return $order->load('items');
            });

            return response()->json([
                'message' => 'Order berhasil dibuat',
                'data' => $order,
            ], 201);

        } catch (InsufficientStockException $e) {

            return response()->json([
                'message' => $e->getMessage(),
            ], 422);

        }
    }
}