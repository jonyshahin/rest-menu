<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'name',
        'price_delta',
        'sku',
        'is_default',
        'sort'
    ];

    protected $casts = [
        'price_delta' => 'decimal:2',
        'is_default' => 'boolean',
        'sort' => 'integer',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
