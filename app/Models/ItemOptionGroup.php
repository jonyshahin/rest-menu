<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ItemOptionGroup extends Pivot
{
    protected $table = 'item_option_groups';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['item_id', 'option_group_id', 'sort'];

    protected $casts = [
        'sort' => 'integer',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function group()
    {
        return $this->belongsTo(OptionGroup::class, 'option_group_id');
    }
}
