<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Item extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'base_price',
        'is_active',
        'calories',
        'spice_level',
        'allergens_json',
        'tags_json'
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'is_active' => 'boolean',
        'calories' => 'integer',
        'spice_level' => 'integer',
        'allergens_json' => 'array',
        'tags_json' => 'array',
    ];

    public function variants()
    {
        return $this->hasMany(ItemVariant::class)->orderBy('sort');
    }

    public function sections()
    {
        return $this->belongsToMany(MenuSection::class, 'menu_section_items')
            ->using(MenuSectionItem::class)
            ->withPivot(['sort', 'created_at', 'updated_at'])
            ->withTimestamps()
            ->orderByPivot('sort');
    }

    public function optionGroups()
    {
        return $this->belongsToMany(OptionGroup::class, 'item_option_groups')
            ->using(ItemOptionGroup::class)
            ->withPivot(['sort', 'created_at', 'updated_at'])
            ->withTimestamps()
            ->orderByPivot('sort');
    }

    public function branchAvailabilities()
    {
        return $this->hasMany(BranchItemAvailability::class);
    }

    public function branches()
    {
        return $this->belongsToMany(Branch::class, 'branch_item_availabilities')
            ->using(BranchItemAvailability::class)
            ->withPivot(['is_available', 'price_override', 'schedule_json', 'created_at', 'updated_at'])
            ->withTimestamps();
    }
}
