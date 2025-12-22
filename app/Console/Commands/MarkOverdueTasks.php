<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class MarkOverdueTasks extends Command
{
    protected $signature = 'tasks:mark-overdue';

    protected $description = 'Mark overdue tasks';

    public function handle()
    {
        Task::where('status', 'Pending')
            ->whereDate('deadline', '<', now())
            ->update(['status' => 'Overdue']);

        $this->info('Overdue tasks updated successfully');
    }
}
