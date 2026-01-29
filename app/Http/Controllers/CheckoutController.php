<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\ShippingService;
use App\Models\ShippingZone;

class CheckoutController extends Controller
{
    /**
     * Display the checkout page
     */
    public function index(ShippingService $shippingService)
    {
        $carts = Auth::user()->carts()->with('product')->get();
        
        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', __('shop.cart_empty_checkout'));
        }

        // Check stock availability
        foreach ($carts as $cart) {
            if ($cart->quantity > $cart->product->stock) {
                return redirect()->route('cart.index')
                    ->with('error', __('shop.stock_changed', ['product' => $cart->product->name]));
            }
        }

        $subtotal = $carts->sum(fn($cart) => ($cart->product->final_price ?? $cart->product->price) * $cart->quantity);
        $shipping = $shippingService->calculate($subtotal, old('shipping_city', auth()->user()->city ?? null));
        $total = $subtotal + $shipping;

        $zones = ShippingZone::where('enabled', true)->orderBy('name')->get();

        return view('checkout.index', compact('carts', 'subtotal', 'shipping', 'total', 'zones'));
    }

    /**
     * Process the checkout and create order
     */
    public function store(Request $request, ShippingService $shippingService)
    {
        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_address' => 'required|string|max:500',
            'shipping_city' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_email' => 'nullable|email|max:255',
            'notes' => 'nullable|string|max:1000',
            // basic numeric validation if client sends a shipping preview
            'shipping_override' => 'nullable|numeric|min:0',
        ]);

        $carts = Auth::user()->carts()->with('product')->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', __('shop.cart_empty_checkout'));
        }

        // Start transaction
        DB::beginTransaction();

        try {
            // Calculate totals (use discount-aware final price)
            $subtotal = $carts->sum(fn($cart) => ($cart->product->final_price ?? $cart->product->price) * $cart->quantity);
            $shipping = $shippingService->calculate($subtotal, $request->shipping_city);
            $total = $subtotal + $shipping;

            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'status' => Order::STATUS_PENDING,
                'total' => $total,
                'shipping_amount' => $shipping,
                'shipping_name' => $request->shipping_name,
                'shipping_address' => $request->shipping_address,
                'shipping_city' => $request->shipping_city,
                'shipping_phone' => $request->shipping_phone,
                'shipping_email' => $request->shipping_email,
                'notes' => $request->notes,
                'payment_method' => 'cash_on_delivery',
                'payment_status' => 'pending',
                'shipping_status' => 'pending',
                'tracking_number' => null,
            ]);

            // Create order items and update stock
            foreach ($carts as $cart) {
                // Check stock one more time
                if ($cart->quantity > $cart->product->stock) {
                    throw new \Exception(__('shop.stock_changed', ['product' => $cart->product->name]));
                }

                // Create order item (store final unit price)
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cart->product->id,
                    'product_name' => $cart->product->name,
                    'quantity' => $cart->quantity,
                    'price' => $cart->product->final_price ?? $cart->product->price,
                ]);

                // Reduce stock
                $cart->product->decrement('stock', $cart->quantity);
            }

            // Clear cart
            Auth::user()->carts()->delete();

            DB::commit();

            return redirect()->route('checkout.success', $order)
                ->with('success', __('shop.order_placed'));

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display order confirmation
     */
    public function success(Order $order)
    {
        // Ensure the order belongs to the authenticated user
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('items.product');

        return view('checkout.success', compact('order'));
    }

    /**
     * Lightweight preview endpoint to recalculate shipping dynamically
     */
    public function shippingPreview(Request $request, ShippingService $shippingService)
    {
        $request->validate([
            'city' => 'nullable|string|max:255',
        ]);

        $carts = Auth::user()->carts()->with('product')->get();
        if ($carts->isEmpty()) {
            return response()->json([
                'error' => __('shop.cart_empty_checkout')
            ], 422);
        }

        $subtotal = $carts->sum(fn($cart) => ($cart->product->final_price ?? $cart->product->price) * $cart->quantity);
        $shipping = $shippingService->calculate($subtotal, $request->input('city'));
        $total = $subtotal + $shipping;

        return response()->json([
            'subtotal' => round($subtotal, 2),
            'shipping' => round($shipping, 2),
            'total' => round($total, 2),
        ]);
    }
}
