<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = User::where('is_admin', false)
            ->withCount('orders')
            ->orderBy('name')
            ->paginate(15);
        return view('Admin.customers.index', compact('customers'));
    }

    public function toggle(User $user)
    {
        if ($user->is_admin) {
            return back()->with('error', 'Cannot toggle admin accounts.');
        }
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', 'User status updated.');
    }
}
