<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OptionGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'min',
        'max',
        'required',
        'is_active'
    ];

    protected $casts = [
        'min' => 'integer',
        'max' => 'integer',
        'required' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function options()
    {
        return $this->hasMany(Option::class)->orderBy('sort');
    }

    public function items()
    {
        return $this->belongsToMany(Item::class, 'item_option_groups')
            ->using(ItemOptionGroup::class)
            ->withPivot(['sort', 'created_at', 'updated_at'])
            ->withTimestamps()
            ->orderByPivot('sort');
    }
}
