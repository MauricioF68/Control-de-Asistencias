<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// --- Imports de Controladores ---
use App\Http\Controllers\Api\TenantController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\GradeController;
use App\Http\Controllers\Api\SectionController;
use App\Http\Controllers\Api\StaffController;
use App\Http\Controllers\Api\JustificationController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\AuthController;

/*
|--------------------------------------------------------------------------
| 🌍 ZONA PÚBLICA (No requieren Token)
|--------------------------------------------------------------------------
*/

// Crear un colegio nuevo (Acción de SuperAdmin del SaaS)
Route::post('/tenants', [TenantController::class, 'store']);

// Iniciar sesión (Cualquier empleado que necesite su Token)
Route::post('/login', [AuthController::class, 'login']);


/*
|--------------------------------------------------------------------------
| 🔐 ZONA PRIVADA (Requieren Token Sanctum y Header X-Tenant)
|--------------------------------------------------------------------------
*/

Route::middleware([\App\Http\Middleware\IdentifyTenant::class, 'auth:sanctum'])->group(function () {

    // 🧑‍💻 Ruta de prueba: ¿Quién soy y qué rol tengo?
    Route::get('/me', function (Request $request) {
        return response()->json([
            'mensaje' => '¡Tienes acceso a la bóveda!',
            'usuario' => $request->user()->name,
            'rol' => $request->user()->roles->first()->name ?? 'Sin rol'
        ]);
    });

    // 🏫 Gestión Académica
    Route::post('/grades', [GradeController::class, 'store']);
    Route::post('/sections', [SectionController::class, 'store']);
    Route::post('/students', [StudentController::class, 'store']);

    // 🧑‍💼 Gestión de Personal y Seguridad
    Route::post('/roles', [RoleController::class, 'store']);
    Route::post('/staff', [StaffController::class, 'store']);

    // ⏱️ Asistencias y Eventos
    Route::post('/activities', [ActivityController::class, 'store']); 
    Route::post('/scan', [AttendanceController::class, 'scan']); // El Escáner
    Route::post('/attendances', [AttendanceController::class, 'store']);
    Route::get('/attendances', [AttendanceController::class, 'index']);
    Route::get('/dashboard-stats', [AttendanceController::class, 'stats']);
    Route::post('/justifications', [JustificationController::class, 'store']);

});