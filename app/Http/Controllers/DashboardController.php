<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $tasksPerEmployee = User::withCount('tasks')->get();

        $hoursPerEmployee = User::withSum('workLogs', 'hours')->get();

        $overdueTasks = Task::where('deadline', '<', Carbon::today())
            ->where('status', '!=', 'Completed')
            ->count();

        return view('dashboard', compact(
            'tasksPerEmployee',
            'hoursPerEmployee',
            'overdueTasks'
        ));
    }
}
