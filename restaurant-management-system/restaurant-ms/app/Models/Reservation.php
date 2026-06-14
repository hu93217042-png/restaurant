<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'table_id',
        'reservation_date',
        'reservation_time',
        'party_size',
        'status',
        'special_requests',
        'confirmed_by',
    ];

    protected $casts = [
        'reservation_date' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    public function confirmedBy()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'warning',
            'confirmed' => 'success',
            'completed' => 'info',
            'cancelled' => 'danger',
            'no_show' => 'secondary',
            default => 'secondary',
        };
    }

    public function getStatusIconAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bi-hourglass-split',
            'confirmed' => 'bi-check-circle',
            'completed' => 'bi-check-all',
            'cancelled' => 'bi-x-circle',
            'no_show' => 'bi-person-x',
            default => 'bi-question-circle',
        };
    }

    public function getFormattedDateTimeAttribute(): string
    {
        return $this->reservation_date->format('M d, Y') . ' at ' . date('g:i A', strtotime($this->reservation_time));
    }
}
