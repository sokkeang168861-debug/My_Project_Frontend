<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('items.product')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($orders);
    }

    public function show(Request $request, $id)
    {
        $order = Order::with('items.product')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json($order);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'shipping_address' => 'required|string',
        ]);

        $cartItems = Cart::with('product')
            ->where('user_id', $request->user()->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['message' => 'Your cart is empty'], 422);
        }

        // Check stock availability before transaction
        foreach ($cartItems as $item) {
            if ($item->product->stock < $item->quantity) {
                return response()->json([
                    'message' => "Insufficient stock for {$item->product->name}. Available: {$item->product->stock}, Requested: {$item->quantity}"
                ], 422);
            }
        }

        try {
            $order = DB::transaction(function () use ($request, $data, $cartItems) {
                $total = 0;

                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'total_price' => 0,
                    'status' => 'pending',
                    'shipping_address' => $data['shipping_address'],
                ]);

                foreach ($cartItems as $item) {
                    $order->items()->create([
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $item->product->price,
                    ]);

                    $total += $item->quantity * $item->product->price;

                    // Safely decrement stock and check if it succeeded
                    $affected = Product::where('id', $item->product_id)
                        ->where('stock', '>=', $item->quantity)
                        ->decrement('stock', $item->quantity);

                    if (!$affected) {
                        throw new \Exception("Insufficient stock for {$item->product->name}. Available: {$item->product->stock}, Requested: {$item->quantity}");
                    }
                }

                $order->update(['total_price' => $total]);

                Cart::where('user_id', $request->user()->id)->delete();

                return $order;
            });

            return response()->json($order->load('items.product'), 201);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
