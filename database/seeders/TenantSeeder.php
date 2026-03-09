<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Multitenancy\Models\Tenant;

class TenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Tenant::query()->create([
            'name' => 'tenant1',
            'domain' => 'tenant1.local',
            'database' => 'laravel_tenant_1',
            'host' => 'laravel_tenant_1',
            'port' => '13306'
        ]);

        Tenant::query()->create([
            'name' => 'tenant2',
            'domain' => 'tenant2.local',
            'database' => 'laravel_tenant_2',
            'host' => 'laravel_tenant_2',
            'port' => '23306'
        ]);
    }
}
