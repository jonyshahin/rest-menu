<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'phone',
        'email',
        'address_json',
        'lat',
        'lng',
        'timezone',
        'opening_hours_json',
        'is_active',
    ];

    protected $casts = [
        'address_json' => 'array',
        'opening_hours_json' => 'array',
        'is_active' => 'boolean',
        'lat' => 'decimal:7',
        'lng' => 'decimal:7',
    ];

    public function itemAvailabilities()
    {
        return $this->hasMany(BranchItemAvailability::class);
    }

    public function items()
    {
        return $this->belongsToMany(Item::class, 'branch_item_availabilities')
            ->using(BranchItemAvailability::class)
            ->withPivot(['is_available', 'price_override', 'schedule_json', 'created_at', 'updated_at'])
            ->withTimestamps();
    }
}
