<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;

class Product extends Model {
    use HasFactory;   

    protected $fillable = [
        'name', 'description', 'price', 'discount', 'stock', 'image', 'category_id'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount' => 'decimal:2'
    ];
    
    // اختياري - للسلة
    public function carts() {
        return $this->hasMany(Cart::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getFinalPriceAttribute(): float
    {
        $p = (float) $this->price;
        $d = (float) ($this->discount ?? 0);
        $final = max($p - $d, 0);
        return round($final, 2);
    }
}
