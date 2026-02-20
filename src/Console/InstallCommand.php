<?php

namespace Vasu\AdminlteTheme\Console;

use Illuminate\Console\Command;

class InstallCommand extends Command
{
    protected $signature = 'vasu-admin-theme:install';
    protected $description = 'Install Vasu AdminLTE Theme Completely';

    public function handle()
    {
        $this->info('Installing AdminLTE...');
        $this->call('adminlte:install');

        $this->info('Publishing Theme Views...');
        $this->call('vendor:publish', [
            '--tag' => 'vasu-theme-views',
            '--force' => true,
        ]);

        $this->info('Publishing Theme Assets...');
        $this->call('vendor:publish', [
            '--tag' => 'vasu-theme-assets',
            '--force' => true,
        ]);

        $this->info('Publishing Config...');
        $this->call('vendor:publish', [
            '--tag' => 'vasu-theme-config',
            '--force' => true,
        ]);

        $this->info('Vasu Theme Installed Successfully!');
    }
}