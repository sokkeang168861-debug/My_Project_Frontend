<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $items = Cart::with('product')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        // Validate and adjust quantities if they exceed stock
        $adjusted = false;
        $warning = '';
        foreach ($items as $item) {
            if ($item->product && $item->quantity > $item->product->stock) {
                $adjusted = true;
                // If stock is 0, remove the item
                if ($item->product->stock == 0) {
                    $item->delete();
                    $warning .= "Removed {$item->product->name} from cart (out of stock). ";
                } else {
                    // Otherwise, adjust to available stock
                    $item->update(['quantity' => $item->product->stock]);
                    $warning .= "Adjusted {$item->product->name} quantity to {$item->product->stock} (available stock). ";
                }
            }
        }

        // Refresh the collection after adjustments
        $items = Cart::with('product')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $response = response()->json($items);
        if ($adjusted && $warning) {
            $response->header('X-Cart-Warning', $warning);
        }

        return $response;
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $quantity = $data['quantity'] ?? 1;
        $product = Product::findOrFail($data['product_id']);

        $item = Cart::firstOrNew([
            'user_id' => $request->user()->id,
            'product_id' => $data['product_id'],
        ]);

        $existingQuantity = $item->exists ? $item->quantity : 0;
        $newQuantity = $existingQuantity + $quantity;

        if ($newQuantity > $product->stock) {
            return response()->json([
                'message' => "Cannot add {$quantity} items. Only {$product->stock} available in stock. You already have {$existingQuantity} in your cart."
            ], 422);
        }

        $item->quantity = $newQuantity;
        $item->save();

        return response()->json($item->load('product'), 201);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $item = Cart::where('user_id', $request->user()->id)->findOrFail($id);
        $product = Product::findOrFail($item->product_id);

        if ($data['quantity'] > $product->stock) {
            return response()->json([
                'message' => "Cannot update quantity. Only {$product->stock} items available in stock."
            ], 422);
        }

        $item->update(['quantity' => $data['quantity']]);

        return response()->json($item->load('product'));
    }

    public function destroy(Request $request, $id)
    {
        Cart::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->delete();

        return response()->json(['message' => 'Item removed from cart']);
    }
}
