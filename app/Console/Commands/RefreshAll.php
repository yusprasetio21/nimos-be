<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RefreshAll extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'refresh-all';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Refresh Cache and Octane';

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle(): void
    {
        $this->call('optimize:clear');
        $this->call('optimize');
        $this->call('octane:reload');
    }
}
