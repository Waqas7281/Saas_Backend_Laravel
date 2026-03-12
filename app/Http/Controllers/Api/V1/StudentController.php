<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\TenantService;
use App\Models\User;

class StudentController extends Controller
{
    // 
    protected $tenantService;
    public function __construct(TenantService  $tenantService){
        $this->tenantService = $tenantService;
    }

    public function index(Request $request){
        // Tenant ID get karo
        $tenantId = $this->tenantService->getCurrentTenantId();
        
        // Agar tenant nahi mila to error do
        if (!$tenantId) {
            return response()->json([
                'success' => false,
                'message' => 'Tenant not found. Please provide valid X-Tenant-ID header.'
            ], 404);
        }
        
        // Ab tenantId ke basis pe students fetch karo
        $students = User::where('tenant_id', $tenantId)->get();
        
        return response()->json([
            'success' => true,
            'tenant_id' => $tenantId,
            'students' => $students,
            'count' => $students->count()
        ]);
    }
}

