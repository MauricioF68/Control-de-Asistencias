<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = ['name'];

    // Un Grado tiene muchas Secciones
    public function sections()
    {
        return $this->hasMany(Section::class);
    }
}