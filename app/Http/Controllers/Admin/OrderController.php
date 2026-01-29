<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of all orders (payments) for admins
     */
    public function index(Request $request)
    {
        $filter = $request->query('filter');
        $q = $request->query('q');

        $orders = Order::with('user')
            ->when($filter === 'pending', fn($q) => $q->where('status', Order::STATUS_PENDING))
            ->when($filter === 'processing', fn($q) => $q->where('status', Order::STATUS_PROCESSING))
            ->when($filter === 'shipped' || $filter === 'arrived' || $filter === 'completed', fn($q) => $q->where('status', Order::STATUS_SHIPPED))
            ->when($filter === 'delivered', fn($q) => $q->where('status', Order::STATUS_DELIVERED))
            ->when($filter === 'cancelled', fn($q) => $q->where('status', Order::STATUS_CANCELLED))
            ->when($q, function ($query) use ($q) {
                $query->where(function ($qq) use ($q) {
                    if (is_numeric($q)) {
                        $qq->orWhere('id', (int)$q);
                    }
                    $qq->orWhereHas('user', function ($u) use ($q) {
                        $u->where('name', 'like', "%{$q}%");
                    });
                });
            })
            ->latest()
            ->paginate(15)
            ->appends(['filter' => $filter, 'q' => $q]);

        $counts = [
            'all' => Order::count(),
            'pending' => Order::where('status', Order::STATUS_PENDING)->count(),
            'processing' => Order::where('status', Order::STATUS_PROCESSING)->count(),
            'shipped' => Order::where('status', Order::STATUS_SHIPPED)->count(),
            'delivered' => Order::where('status', Order::STATUS_DELIVERED)->count(),
            'cancelled' => Order::where('status', Order::STATUS_CANCELLED)->count(),
        ];

        return view('Admin.orders.index', [
            'orders' => $orders,
            'filter' => $filter,
            'counts' => $counts,
            'q' => $q,
        ]);
    }

    /**
     * Show order details
     */
    public function show(Order $order)
    {
        $order->load(['user','items.product']);
        return view('Admin.orders.show', compact('order'));
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:'.implode(',', [
                Order::STATUS_PENDING,
                Order::STATUS_PROCESSING,
                Order::STATUS_SHIPPED,
                Order::STATUS_DELIVERED,
                Order::STATUS_CANCELLED,
            ]),
        ]);

        $order->update(['status' => $request->status]);

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Order status updated.');
    }
}
