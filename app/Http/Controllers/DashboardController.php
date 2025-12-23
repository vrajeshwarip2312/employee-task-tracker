<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $tasksPerEmployee = User::withCount([
            'tasks as tasks_count' => function ($q) {
                $q->whereNotNull('assigned_to');
            },
        ])->get();

        $hoursPerEmployee = User::withSum('workLogs', 'hours')->get();

        $overdueTasks = Task::where('deadline', '<', now())
            ->where('status', '!=', 'Completed')
            ->count();

        return view('dashboard', compact(
            'tasksPerEmployee',
            'hoursPerEmployee',
            'overdueTasks'
        ));
    }
}
