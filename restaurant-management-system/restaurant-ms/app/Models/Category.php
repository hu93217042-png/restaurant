<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'icon',
        'sort_order',
    ];

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }

    public function getActiveItemsCountAttribute(): int
    {
        return $this->menuItems()->where('status', 'available')->count();
    }
}
