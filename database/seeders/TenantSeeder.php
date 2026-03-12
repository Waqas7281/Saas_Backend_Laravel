<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tenant;

class TenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Tenant::create([
            'name' => 'Delhi Public School',
            'subdomain' => 'dps',
            'email' => 'dps@school.com',
            'phone' => '9876543210',
            'address' => 'Delhi, India',
            'status' => 'active',
            // 'settings' => ['theme' => 'blue', 'currency' => 'INR']
        ]);

        Tenant::create([
            'name' => 'City Convent School',
            'subdomain' => 'city',
            'email' => 'city@school.com',
            'phone' => '1234567890',
            'address' => 'Mumbai, India',
            'status' => 'trial',
            // 'settings' => ['theme' => 'green', 'currency' => 'INR']
        ]);

        Tenant::create([
            'name' => 'St Mary School',
            'subdomain' => 'stmary',
            'email' => 'stmary@school.com',
            'phone' => '9876543211',
            'address' => 'Chennai, India',
            'status' => 'active',
            'settings' => ['theme' => 'red', 'currency' => 'INR']
        ]);

        $this->command->info('✅ 3 Tenants created successfully!');
    
    }
}
