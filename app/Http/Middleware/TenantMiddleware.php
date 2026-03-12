<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Tenant;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // 1. Header se tenant ID dhundho (API calls ke liye) - SABSE PEHLE
        $tenantId = $request->header('X-Tenant-ID');
        
        $tenant = null;
        
        // 2. Agar header mein ID hai to usse dhundho
        if ($tenantId) {
            $tenant = Tenant::find($tenantId);
        } 
        
        // 3. Agar header se nahi mila to subdomain se dhundho
        if (!$tenant) {
            // Host se subdomain extract karo (port hata kar)
            $host = $request->getHost();
            $hostWithoutPort = explode(':', $host)[0]; // Port hata do
            $subdomain = explode('.', $hostWithoutPort)[0];
            
            // Agar subdomain hai aur wo www/admin/localhost nahi hai to dhundho
            if ($subdomain && !in_array($subdomain, ['www', 'admin', 'localhost', '127.0.0.1'])) {
                $tenant = Tenant::where('subdomain', $subdomain)->first();
            }
        }
        
        // 4. Agar tenant nahi mila to error do
        if (!$tenant) {
            return response()->json([
                'success' => false,
                'message' => 'Tenant not found. Please provide valid X-Tenant-ID header or use a valid subdomain.',
                'host' => $request->getHost(),
                'debug' => [
                    'subdomain' => isset($subdomain) ? $subdomain : null,
                    'tenant_id_header' => $tenantId
                ]
            ], 404);
        }
        
        // 5. Tenant ko request mein add karo (aage ke liye)
        $request->merge(['tenant' => $tenant]);
        $request->attributes->set('tenant', $tenant);
        
        // 6. Aage badho
        return $next($request);
    }
}