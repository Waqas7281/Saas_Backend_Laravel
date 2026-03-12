<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Services\TenantService;
use App\Http\Controllers\Api\V1\StudentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/test-tenant', function() {
    $tenant = request()->get('tenant');
    
    return response()->json([
        'success' => true,
        'message' => 'Tenant found!',
        'tenant' => [
            'id' => $tenant->id,
            'name' => $tenant->name,
            'subdomain' => $tenant->subdomain,
            'email' => $tenant->email,
            'status' => $tenant->status
        ]
    ]);
})->middleware('tenant');  // ✅ Tenant middleware laga do


Route::get('/test-tenant-service', function(TenantService $tenantService) {
    $currentTenant = $tenantService->getCurrentTenant();
    
    return response()->json([
        'success' => true,
        'current_tenant' => $currentTenant ? [
            'id' => $currentTenant->id,
            'name' => $currentTenant->name,
            'subdomain' => $currentTenant->subdomain,
            'status' => $currentTenant->status
        ] : null,
        'tenant_id' => $tenantService->getCurrentTenantId(),
        'is_active' => $tenantService->isActive(),
        'is_trial' => $tenantService->isTrial(),
        'setting' => $tenantService->getSetting('theme', 'default')
    ]);
})->middleware('tenant'); 

Route::middleware(['tenant'])->group(function(){
    Route::get('/students', [StudentController::class, 'index']);
});

Route::post('/test-token',function(Request $request){
return response()->json([
        'success'=>true,
        'message'=>'Token is valid',
        'token'=>$request->bearerToken()
    ]);
})->middleware('auth:sanctum');