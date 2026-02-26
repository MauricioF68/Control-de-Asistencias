<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstitutionType extends Model
{
    protected $table = 'institution_types';
    protected $fillable = ['name', 'slug', 'default_config'];
    protected $casts = ['default_config' => 'array'];
}