<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Student extends Model
{
    protected $fillable = [
        'first_name', 
        'last_name', 
        'code', 
        'birth_date',
        'section_id',
        'guardian_id', 
        'status',
        'qr_code'
    ];

    // Esto se ejecuta automáticamente cuando vas a CREAR un alumno
    protected static function booted()
    {
        static::creating(function ($student) {
            if ($student->birth_date && $student->last_name && $student->code) {
                // TU FÓRMULA: Letra Apellido + DNI (Code) + Año Nacimiento
                $letter = strtoupper(substr($student->last_name, 0, 1)); // Primera letra apellido
                $year = Carbon::parse($student->birth_date)->year; // Año nacimiento
                
                // Resultado: P7778882010
                $student->qr_code = $letter . $student->code . $year;
            }
        });
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    // Relación con Justificaciones
    public function justifications()
    {
        return $this->hasMany(Justification::class);
    }

    public function guardian()
    {
        return $this->belongsTo(Guardian::class);
    }
}