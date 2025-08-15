<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'subject_type',
        'subject_id',
        'branch_slug',
        'table_code',
        'client_ip',
        'user_agent',
        'meta'
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function subject()
    {
        return $this->morphTo();
    }
}
