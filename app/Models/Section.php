<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    protected $fillable = ['grade_id', 'name'];

    // Una Sección pertenece a un Grado
    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    // Una Sección tiene muchos Alumnos
    public function students()
    {
        return $this->hasMany(Student::class);
    }
}