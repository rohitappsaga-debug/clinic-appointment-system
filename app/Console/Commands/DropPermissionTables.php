<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DropPermissionTables extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:drop-permission-tables';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Drop Spatie permission tables to fix migration issues';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Dropping Spatie permission tables...');

        \Illuminate\Support\Facades\Schema::dropIfExists('role_has_permissions');
        \Illuminate\Support\Facades\Schema::dropIfExists('model_has_roles');
        \Illuminate\Support\Facades\Schema::dropIfExists('model_has_permissions');
        \Illuminate\Support\Facades\Schema::dropIfExists('roles');
        \Illuminate\Support\Facades\Schema::dropIfExists('permissions');

        $this->info('Tables dropped successfully.');
    }
}
