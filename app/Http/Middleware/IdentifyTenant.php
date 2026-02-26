<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Tenant;

class IdentifyTenant
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Exigimos que la petición traiga el carnet del colegio en el Header
        $tenantId = $request->header('X-Tenant');

        if (!$tenantId) {
            return response()->json(['error' => 'Seguridad: Falta especificar el colegio (Header X-Tenant)'], 400);
        }

        // 2. Buscamos el colegio
        $tenant = Tenant::find($tenantId);
        if (!$tenant) {
            return response()->json(['error' => 'Seguridad: El colegio indicado no existe'], 404);
        }

        // 3. ¡Entramos al colegio automáticamente! 
        tenancy()->initialize($tenant);

        // 4. Dejamos que la petición continúe su camino
        return $next($request);
    }
}