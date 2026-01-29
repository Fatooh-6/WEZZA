<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status',
        'total',
        'shipping_amount',
        'shipping_name',
        'shipping_address',
        'shipping_city',
        'shipping_phone',
        'shipping_email',
        'notes',
        'payment_method',
        'payment_status',
        'shipping_status',
        'tracking_number',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'shipping_amount' => 'decimal:2',
    ];

    /**
     * Order statuses
     */
    const STATUS_PENDING = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_SHIPPED = 'shipped';
    const STATUS_DELIVERED = 'delivered';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * Get all available statuses
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_PENDING => __('shop.status_pending'),
            self::STATUS_PROCESSING => __('shop.status_processing'),
            self::STATUS_SHIPPED => __('shop.status_shipped'),
            self::STATUS_DELIVERED => __('shop.status_delivered'),
            self::STATUS_CANCELLED => __('shop.status_cancelled'),
        ];
    }

    /**
     * Get the user that owns the order
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the order items
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the status label
     */
    public function getStatusLabelAttribute(): string
    {
        return self::statuses()[$this->status] ?? $this->status;
    }

    /**
     * Get the status color for badges
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PENDING => 'warning',
            self::STATUS_PROCESSING => 'info',
            self::STATUS_SHIPPED => 'primary',
            self::STATUS_DELIVERED => 'success',
            self::STATUS_CANCELLED => 'danger',
            default => 'default',
        };
    }
}
