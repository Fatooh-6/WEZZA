<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingSetting extends Model
{
    protected $fillable = [
        'global_flat_rate',
        'free_over_total_enabled',
        'free_over_total_amount',
    ];

    protected $casts = [
        'global_flat_rate' => 'decimal:2',
        'free_over_total_enabled' => 'boolean',
        'free_over_total_amount' => 'decimal:2',
    ];
}
