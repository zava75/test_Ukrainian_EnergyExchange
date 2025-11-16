<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;

class StartProject extends Command
{
    protected $signature = 'project:start {--refresh : Full project refresh}';
    protected $description = 'Command to start or refresh a Laravel project';

    public function handle():void
    {
        if ($this->option('refresh')) {
            $this->info('Performing full project refresh...');
            $this->refreshProject();
        } else {
            $this->info('Starting the project...');
            $this->startProject();
        }
    }

    private function startProject():void
    {
        $this->info('Generating application key...');
        $this->call('key:generate');
        $this->info('Generating storage link...');
        $this->call('storage:link');

        $this->info('Running migrations...');
        $this->call('migrate');
        $this->info('Running testing migrations...');
        $this->call('migrate', [
            '--database' => 'mysql_test',
        ]);
        $this->info('Running seeders...');
        $this->call('db:seed');

        $this->info('Caching optimize clear...');
        $this->call('optimize:clear');
        $this->info('Caching optimize...');
        $this->call('optimize');

        $this->info('Project started successfully!');
    }

    private function refreshProject():void
    {

        $this->info('Running migrations refresh...');
        $this->call('migrate:fresh');
        $this->info('Running migrations testing refresh...');
        $this->call('migrate:fresh', [
            '--database' => 'mysql_test',
        ]);
        $this->info('Running seeders refresh...');
        $this->call('db:seed');

        $this->info('Caching optimize clear...');
        $this->call('optimize:clear');
        $this->info('Caching optimize...');
        $this->call('optimize');

        $this->info('Project refresh completed!');
    }
}
