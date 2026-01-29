<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingSetting;
use App\Models\ShippingZone;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function index()
    {
        $settings = ShippingSetting::first();
        if (!$settings) {
            $settings = ShippingSetting::create([
                'global_flat_rate' => 10.00,
                'free_over_total_enabled' => false,
                'free_over_total_amount' => 0,
            ]);
        }
        $zones = ShippingZone::orderBy('name')->get();
        return view('Admin.shipping.index', compact('settings', 'zones'));
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'global_flat_rate' => ['required','numeric','min:0'],
            'free_over_total_enabled' => ['nullable','boolean'],
            'free_over_total_amount' => ['required','numeric','min:0'],
        ]);

        $settings = ShippingSetting::first();
        if (!$settings) {
            $settings = new ShippingSetting();
        }
        $settings->global_flat_rate = $data['global_flat_rate'];
        $settings->free_over_total_enabled = (bool)($data['free_over_total_enabled'] ?? false);
        $settings->free_over_total_amount = $data['free_over_total_amount'];
        $settings->save();

        return redirect()->route('admin.shipping.index')->with('success', 'Shipping settings updated');
    }

    public function storeZone(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'rate' => ['required','numeric','min:0'],
            'enabled' => ['nullable','boolean'],
        ]);

        ShippingZone::create([
            'name' => $data['name'],
            'rate' => $data['rate'],
            'enabled' => (bool)($data['enabled'] ?? true),
        ]);

        return redirect()->route('admin.shipping.index')->with('success', 'Zone added');
    }

    public function updateZone(Request $request, ShippingZone $zone)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'rate' => ['required','numeric','min:0'],
            'enabled' => ['nullable','boolean'],
        ]);

        $zone->update([
            'name' => $data['name'],
            'rate' => $data['rate'],
            'enabled' => (bool)($data['enabled'] ?? false),
        ]);

        return redirect()->route('admin.shipping.index')->with('success', 'Zone updated');
    }

    public function destroyZone(ShippingZone $zone)
    {
        $zone->delete();
        return redirect()->route('admin.shipping.index')->with('success', 'Zone deleted');
    }
}
