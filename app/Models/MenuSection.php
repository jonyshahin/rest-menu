<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_id',
        'name',
        'description',
        'sort',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function items()
    {
        return $this->belongsToMany(Item::class, 'menu_section_items')
            ->using(MenuSectionItem::class)
            ->withPivot(['sort', 'created_at', 'updated_at'])
            ->withTimestamps()
            ->orderByPivot('sort');
    }
}
