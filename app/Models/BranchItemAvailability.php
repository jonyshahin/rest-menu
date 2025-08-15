<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class BranchItemAvailability extends Pivot
{
    protected $table = 'branch_item_availabilities';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'branch_id',
        'item_id',
        'is_available',
        'price_override',
        'schedule_json'
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'price_override' => 'decimal:2',
        'schedule_json' => 'array',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
