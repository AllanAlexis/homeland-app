<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class WaitForDatabase extends Command
{
    protected $signature   = 'wait:db';
    protected $description = 'Wait for database connection';

    public function handle()
    {
        $this->info('Waiting for database connection...');

        $maxAttempts = 30;
        $attempt     = 0;

        while ($attempt < $maxAttempts) {
            try {
                DB::connection()->getPdo();
                $this->info('Database connection established!');
                return 0;
            } catch (Exception $e) {
                $attempt++;
                $this->warn("Database connection failed (attempt {$attempt}/{$maxAttempts}): " . $e->getMessage());
                sleep(2);
            }
        }

        $this->error('Unable to connect to database after multiple attempts.');
        return 1;
    }
}
