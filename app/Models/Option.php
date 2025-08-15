<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Option extends Model
{
    use HasFactory;

    protected $fillable = [
        'option_group_id',
        'name',
        'price_delta',
        'sort',
        'is_active'
    ];

    protected $casts = [
        'price_delta' => 'decimal:2',
        'sort' => 'integer',
        'is_active' => 'boolean',
    ];

    public function group()
    {
        return $this->belongsTo(OptionGroup::class, 'option_group_id');
    }
}
