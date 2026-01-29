<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderApiController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $perPage = (int) $request->query('per_page', 15);

        $orders = Order::with(['user', 'items.product'])
            ->when($q, function ($builder) use ($q) {
                $builder->where(function ($qq) use ($q) {
                    if (is_numeric($q)) {
                        $qq->orWhere('id', (int) $q);
                    }
                    $qq->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$q}%"));
                });
            })
            ->latest()
            ->paginate($perPage);

        $data = $orders->getCollection()->map(fn($o) => $this->serializeOrder($o));

        return response()->json([
            'data' => $data,
            'meta' => [
                'current_page' => $orders->currentPage(),
                'per_page' => $orders->perPage(),
                'total' => $orders->total(),
                'last_page' => $orders->lastPage(),
            ],
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);
        return response()->json($this->serializeOrder($order));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'shipping_name' => ['required', 'string', 'max:255'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'shipping_city' => ['required', 'string', 'max:255'],
            'shipping_phone' => ['required', 'string', 'max:20'],
            'shipping_email' => ['nullable', 'email', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['nullable', 'in:cash_on_delivery,card,online'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        return DB::transaction(function () use ($data) {
            $productMap = Product::whereIn('id', collect($data['items'])->pluck('product_id'))->get()->keyBy('id');

            $subtotal = 0.0;
            foreach ($data['items'] as $it) {
                $p = $productMap[$it['product_id']] ?? null;
                if (!$p) abort(422, "Invalid product in items.");
                if ($it['quantity'] > $p->stock) abort(422, "Insufficient stock for product ID {$p->id}");
                $unit = (float) ($p->final_price ?? $p->price);
                $subtotal += $unit * (int) $it['quantity'];
            }

            $shipping = 10.00; // flat rate
            $total = $subtotal + $shipping;

            $order = Order::create([
                'user_id' => $data['user_id'],
                'status' => Order::STATUS_PENDING,
                'total' => $total,
                'shipping_name' => $data['shipping_name'],
                'shipping_address' => $data['shipping_address'],
                'shipping_city' => $data['shipping_city'],
                'shipping_phone' => $data['shipping_phone'],
                'shipping_email' => $data['shipping_email'] ?? null,
                'notes' => $data['notes'] ?? null,
                'payment_method' => $data['payment_method'] ?? 'cash_on_delivery',
                'payment_status' => 'pending',
                'shipping_status' => 'pending',
                'tracking_number' => null,
            ]);

            foreach ($data['items'] as $it) {
                $p = $productMap[$it['product_id']];
                $unit = (float) ($p->final_price ?? $p->price);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $p->id,
                    'product_name' => $p->name,
                    'quantity' => (int) $it['quantity'],
                    'price' => $unit,
                ]);

                $p->decrement('stock', (int) $it['quantity']);
            }

            $order->load(['user', 'items.product']);
            return response()->json($this->serializeOrder($order), 201);
        });
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['nullable', 'in:'.implode(',', [
                Order::STATUS_PENDING,
                Order::STATUS_PROCESSING,
                Order::STATUS_SHIPPED,
                Order::STATUS_DELIVERED,
                Order::STATUS_CANCELLED,
            ])],
            'payment_status' => ['nullable', 'in:pending,paid,failed,refunded'],
            'shipping_status' => ['nullable', 'in:pending,shipped,delivered,cancelled'],
            'tracking_number' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['nullable', 'in:cash_on_delivery,card,online'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $order->update(array_filter($data, fn($v) => !is_null($v)));
        $order->load(['user', 'items.product']);
        return response()->json($this->serializeOrder($order));
    }

    public function destroy(Order $order)
    {
        $order->items()->delete();
        $order->delete();
        return response()->json(['deleted' => true]);
    }

    private function serializeOrder(Order $o): array
    {
        return [
            'id' => $o->id,
            'status' => $o->status,
            'status_label' => method_exists($o, 'getStatusLabelAttribute') ? $o->status_label : $o->status,
            'total' => (float) $o->total,
            'payment_method' => $o->payment_method,
            'payment_status' => $o->payment_status,
            'shipping_status' => $o->shipping_status,
            'tracking_number' => $o->tracking_number,
            'shipping' => [
                'name' => $o->shipping_name,
                'address' => $o->shipping_address,
                'city' => $o->shipping_city,
                'phone' => $o->shipping_phone,
                'email' => $o->shipping_email,
            ],
            'user' => $o->user ? [
                'id' => $o->user->id,
                'name' => $o->user->name,
                'email' => $o->user->email,
            ] : null,
            'items' => $o->items->map(fn($it) => [
                'product_id' => $it->product_id,
                'name' => $it->product_name ?? ($it->product->name ?? null),
                'quantity' => (int) $it->quantity,
                'unit_price' => (float) $it->price,
                'subtotal' => (float) $it->price * (int) $it->quantity,
            ])->values(),
            'created_at' => $o->created_at,
        ];
    }
}
