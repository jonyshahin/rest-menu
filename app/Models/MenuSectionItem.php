<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class MenuSectionItem extends Pivot
{
    protected $table = 'menu_section_items';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'menu_section_id',
        'item_id',
        'sort'
    ];

    protected $casts = [
        'sort' => 'integer',
    ];

    public function section()
    {
        return $this->belongsTo(MenuSection::class, 'menu_section_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
