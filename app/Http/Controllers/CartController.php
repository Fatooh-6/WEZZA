<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display the shopping cart
     */
    public function index()
    {
        $carts = Auth::user()->carts()->with('product')->get();
        
        $subtotal = $carts->sum(function ($cart) {
            $unit = $cart->product->final_price ?? $cart->product->price;
            return $unit * $cart->quantity;
        });
        
        $shipping = $subtotal > 0 ? 10.00 : 0; // Fixed shipping cost
        $total = $subtotal + $shipping;
        
        return view('cart', compact('carts', 'subtotal', 'shipping', 'total'));
    }

    /**
     * Add a product to cart
     */
    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'nullable|integer|min:1|max:' . $product->stock,
        ]);

        $quantity = $request->input('quantity', 1);
        
        $cart = Auth::user()->carts()->where('product_id', $product->id)->first();
        
        if ($cart) {
            // Update existing cart item
            $newQuantity = min($cart->quantity + $quantity, $product->stock);
            $cart->update(['quantity' => $newQuantity]);
        } else {
            // Create new cart item
            Auth::user()->carts()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }
        
        return redirect()->back()->with('success', __('shop.added_to_cart'));
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request, Cart $cart)
    {
        // Ensure the cart belongs to the authenticated user
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $cart->product->stock,
        ]);

        $cart->update(['quantity' => $request->quantity]);

        return redirect()->route('cart.index')->with('success', __('shop.cart_updated'));
    }

    /**
     * Remove a product from cart
     */
    public function remove(Product $product)
    {
        Auth::user()->carts()->where('product_id', $product->id)->delete();
        
        return redirect()->back()->with('success', __('shop.removed_from_cart'));
    }
}
