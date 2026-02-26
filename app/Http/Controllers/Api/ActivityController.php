<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\Tenant;

class ActivityController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'name' => 'required|string',
            'start_time' => 'required|date',
            'tolerance_minutes' => 'integer'
        ]);

        $tenant = Tenant::find($request->tenant_id);
        tenancy()->initialize($tenant);

        $activity = Activity::create([
            'name' => $request->name,
            'start_time' => $request->start_time,
            'tolerance_minutes' => $request->tolerance_minutes ?? 15,
            'is_active' => true
        ]);

        tenancy()->end();

        return response()->json($activity, 201);
    }
}