<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule; // <--- 1. Importamos la herramienta de programación

// El comando de ejemplo que ya traía Laravel
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// --- NUESTRO ROBOT AUTOMÁTICO ---
// 2. Le decimos al sistema que ejecute nuestro comando cada minuto
Schedule::command('attendance:close')->everyMinute();