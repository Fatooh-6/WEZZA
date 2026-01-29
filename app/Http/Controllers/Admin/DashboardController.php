<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', Order::STATUS_PENDING)->count();
        $processingOrders = Order::where('status', Order::STATUS_PROCESSING)->count();
        $shippedOrders = Order::where('status', Order::STATUS_SHIPPED)->count();
        $deliveredOrders = Order::where('status', Order::STATUS_DELIVERED)->count();
        $cancelledOrders = Order::where('status', Order::STATUS_CANCELLED)->count();
        $totalRevenue = Order::where('status', Order::STATUS_DELIVERED)->sum('total');

        $latestOrders = Order::with('user')->latest()->limit(8)->get();

        $statusCounts = [
            'Pending' => $pendingOrders,
            'Processing' => $processingOrders,
            'Shipped' => $shippedOrders,
            'Delivered' => $deliveredOrders,
            'Cancelled' => $cancelledOrders,
        ];

        return view('Admin.dashboard', compact('totalOrders','pendingOrders','deliveredOrders','totalRevenue','latestOrders','statusCounts'));
    }
}
