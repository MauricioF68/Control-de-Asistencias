<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = ['name', 'start_time', 'tolerance_minutes', 'is_active'];

    protected $casts = [
        'start_time' => 'datetime',
        'close_time' => 'datetime',
        'is_active' => 'boolean',
        'is_closed' => 'boolean'
    ];
}