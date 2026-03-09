<?php

declare(strict_types=1);

namespace App\Tenant\Tasks;

use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Spatie\Multitenancy\Concerns\UsesMultitenancyConfig;
use Spatie\Multitenancy\Contracts\IsTenant;
use Spatie\Multitenancy\Tasks\SwitchTenantTask;

class SwitchConnParamsTask implements SwitchTenantTask
{
    use UsesMultitenancyConfig;

    public function __construct(private readonly ConfigRepository $config)
    {
    }

    public function makeCurrent(IsTenant $tenant): void
    {
        $tenantConnectionName = $this->tenantDatabaseConnectionName();
        $host = $tenant->getAttribute('host');
        $port = $tenant->getAttribute('port');
        $database = $tenant->getDatabaseName();

        $this->config->set("database.connections.{$tenantConnectionName}", [
                'driver' => 'mysql',
                'host' => $host,
                'port' => $port,
                'database' => $database,
                'username' => 'tenant',
                'password' => 'tenant',
            ]);
    }

    public function forgetCurrent(): void
    {
        // do nothing
    }
}
