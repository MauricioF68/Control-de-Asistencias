<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guardian extends Model
{
    protected $fillable = ['document', 'first_name', 'last_name', 'phone', 'email'];

    // Un apoderado puede tener muchos alumnos (Hermanos)
    public function students()
    {
        return $this->hasMany(Student::class);
    }
}