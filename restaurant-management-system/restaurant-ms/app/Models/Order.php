<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_id',
        'table_id',
        'user_id',
        'total_price',
        'discount',
        'tax',
        'final_price',
        'status',
        'payment_method',
        'payment_status',
        'notes',
    ];

    protected $casts = [
        'total_price' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'final_price' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($order) {
            $order->order_number = 'ORD-' . date('Ymd') . '-' . str_pad(static::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);
        });
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function calculateTotal(): void
    {
        $subtotal = $this->items()->sum(\DB::raw('quantity * price'));
        $this->total_price = $subtotal;
        $this->tax = $subtotal * 0.10; // 10% tax
        $this->final_price = $subtotal + $this->tax - ($this->discount ?? 0);
        $this->save();
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'new' => 'primary',
            'preparing' => 'warning',
            'ready' => 'info',
            'delivered' => 'success',
            'cancelled' => 'danger',
            default => 'secondary',
        };
    }

    public function getStatusIconAttribute(): string
    {
        return match ($this->status) {
            'new' => 'bi-plus-circle',
            'preparing' => 'bi-fire',
            'ready' => 'bi-bell',
            'delivered' => 'bi-check-circle',
            'cancelled' => 'bi-x-circle',
            default => 'bi-question-circle',
        };
    }

    public function getPaymentStatusColorAttribute(): string
    {
        return match ($this->payment_status) {
            'paid' => 'success',
            'pending' => 'warning',
            'refunded' => 'info',
            default => 'secondary',
        };
    }
}
