<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Jobs\Task\SendDailyTaskSummary;
use Illuminate\Console\Command;

class SendDailyTaskSummaries extends Command
{

    protected $signature = 'tasks:send-daily-summaries';
    
    protected $description = 'Send daily task summaries to all users';

    public function handle(): int
    {
        $this->info('Dispatching daily task summary jobs...');

        try {
            SendDailyTaskSummary::dispatch();
            
            $this->info('Daily task summary jobs dispatched successfully!');
            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Failed to dispatch daily task summary jobs: ' . $e->getMessage());
            return self::FAILURE;
        }
    }
}
