<?php
namespace App\Services;

use App\Models\ShippingSetting;
use App\Models\ShippingZone;

class ShippingService
{
    public function calculate(float $subtotal, ?string $city = null): float
    {
        $settings = ShippingSetting::query()->first();
        if (!$settings) {
            // sensible defaults if not configured yet
            $global = 10.00;
            $freeEnabled = false;
            $freeAmount = 0.0;
        } else {
            $global = (float) $settings->global_flat_rate;
            $freeEnabled = (bool) $settings->free_over_total_enabled;
            $freeAmount = (float) $settings->free_over_total_amount;
        }

        if ($freeEnabled && $subtotal >= $freeAmount) {
            return 0.0;
        }

        // City/Region override by name (case-insensitive)
        if ($city) {
            $zone = ShippingZone::query()
                ->where('enabled', true)
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($city)])
                ->first();
            if ($zone) {
                return max((float) $zone->rate, 0.0);
            }
        }

        return max($global, 0.0);
    }
}
