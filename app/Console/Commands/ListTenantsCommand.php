<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Multitenancy\Models\Tenant;

class ListTenantsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:list-tenants';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Lists all tenants';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tenants = Tenant::query()->get();

        foreach ($tenants as $tenant) {
            $this->info($tenant->name . ' ' . $tenant->domain);
        }
    }
}
