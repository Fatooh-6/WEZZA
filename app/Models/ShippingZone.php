<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingZone extends Model
{
    protected $fillable = [
        'name',
        'rate',
        'enabled',
    ];

    protected $casts = [
        'rate' => 'decimal:2',
        'enabled' => 'boolean',
    ];
}
