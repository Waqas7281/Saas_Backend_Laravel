<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Testing Tenant-User Relationship ===\n\n";

// Get first tenant
$tenant = App\Models\Tenant::first();
echo "Tenant: " . $tenant->name . " (ID: " . $tenant->id . ")\n";

// Create a user with tenant_id
$user = App\Models\User::create([
    'name' => 'Test User',
    'email' => 'test' . time() . '@test.com',
    'password' => 'password',
    'tenant_id' => $tenant->id
]);

echo "User created: " . $user->name . " (ID: " . $user->id . ", tenant_id: " . $user->tenant_id . ")\n";

// Access tenant from user
echo "User's tenant: " . $user->tenant->name . "\n";

// Access users from tenant
echo "\nAll users in this tenant:\n";
foreach ($tenant->users as $u) {
    echo "  - " . $u->name . " (" . $u->email . ")\n";
}

echo "\n=== Test Complete ===\n";

