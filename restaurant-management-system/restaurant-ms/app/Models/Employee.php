<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'salary',
        'hire_date',
        'status',
        'address',
        'emergency_contact',
        'avatar',
    ];

    protected $casts = [
        'hire_date' => 'date',
        'salary' => 'decimal:2',
    ];

    const ROLES = ['manager', 'waiter', 'cashier', 'chef', 'host', 'cleaner'];

    public function getRoleColorAttribute(): string
    {
        return match ($this->role) {
            'manager' => 'primary',
            'waiter' => 'info',
            'cashier' => 'success',
            'chef' => 'warning',
            'host' => 'purple',
            default => 'secondary',
        };
    }

    public function getRoleIconAttribute(): string
    {
        return match ($this->role) {
            'manager' => 'bi-person-badge',
            'waiter' => 'bi-cup-hot',
            'cashier' => 'bi-cash-register',
            'chef' => 'bi-egg-fried',
            'host' => 'bi-door-open',
            default => 'bi-person',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return $this->status === 'active' ? 'success' : 'danger';
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=random&color=fff&size=128';
    }

    public function getYearsOfServiceAttribute(): string
    {
        if (!$this->hire_date) return '0';
        $diff = $this->hire_date->diff(now());
        if ($diff->y > 0) return $diff->y . 'y ' . $diff->m . 'm';
        return $diff->m . ' months';
    }
}
