<?php

namespace App\Services;

use App\Models\Tenant;
use Illuminate\Http\Request;

class TenantService
{
    /**
     * @var Tenant|null
     */
    protected static $currentTenant = null;

    /**
     * Request se current tenant dhundho
     */
    public function getCurrentTenant(Request $request = null)
    {
        // Agar already fetch kar rakha hai to wahi do
        if (self::$currentTenant) {
            return self::$currentTenant;
        }

        $request = $request ?: request();
        
        // 1. Request mein tenant hai to use lo (middleware ne daala hoga)
        if ($request->has('tenant')) {
            self::$currentTenant = $request->get('tenant');
            return self::$currentTenant;
        }

        // 2. Header se tenant ID dhundho (API calls ke liye) - SABSE PEHLE
        $tenantId = $request->header('X-Tenant-ID');
        if ($tenantId) {
            self::$currentTenant = Tenant::find($tenantId);
            return self::$currentTenant;
        }

        // 3. Subdomain se dhundho (port handle karo)
        $host = $request->getHost();
        $hostWithoutPort = explode(':', $host)[0]; // Port hata do
        $subdomain = explode('.', $hostWithoutPort)[0];
        
        if ($subdomain && !in_array($subdomain, ['www', 'admin', 'localhost', '127.0.0.1'])) {
            self::$currentTenant = Tenant::where('subdomain', $subdomain)->first();
            return self::$currentTenant;
        }

        return null;
    }

    /**
     * Current tenant ID do
     */
    public function getCurrentTenantId(Request $request = null)
    {
        $tenant = $this->getCurrentTenant($request);
        return $tenant ? $tenant->id : null;
    }

    /**
     * Reset tenant (for testing)
     */
    public static function reset()
    {
        self::$currentTenant = null;
    }
}

