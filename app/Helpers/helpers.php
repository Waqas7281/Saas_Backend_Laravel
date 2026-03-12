<?php

// Custom helper functions for the application

if (!function_exists('getTenantId')) {
    /**
     * Get the current tenant ID from the request
     */
    function getTenantId()
    {
        return request()->header('X-Tenant-ID') ?? null;
    }
}

if (!function_exists('getCurrentTenant')) {
    /**
     * Get the current tenant model
     */
    function getCurrentTenant()
    {
        $tenantId = getTenantId();
        if ($tenantId) {
            return \App\Models\Tenant::find($tenantId);
        }
        return null;
    }
}

