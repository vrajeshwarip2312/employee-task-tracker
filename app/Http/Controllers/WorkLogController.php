<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\WorkLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class WorkLogController extends Controller
{
    public function store(Request $request, Task $task)
    {

        if ($task->logged_hours == 0) {
            $task->update(['status' => 'In Progress']);
        }

        // when completed
        if (($totalLogged + $request->hours) >= $task->estimated_hours) {
            $task->update(['status' => 'Completed']);
        }

        if ($task->assigned_to !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'work_date' => 'required|date',
            'hours' => 'required|integer|min:1',
        ]);

        $totalLogged = $task->workLogs()->sum('hours');

        if (($totalLogged + $request->hours) > $task->estimated_hours) {
            return back()->withErrors([
                'hours' => 'Logged hours exceed estimated hours',
            ]);
        }

        if ($task->status === 'Completed') {
            return back()->withErrors([
                'hours' => 'Cannot log hours on a completed task',
            ]);
        }

        if (Carbon::parse($request->work_date)->isFuture()) {
            return back()->withErrors([
                'work_date' => 'Future date not allowed',
            ]);
        }

        WorkLog::create([
            'task_id' => $task->id,
            'user_id' => Auth::id(),
            'work_date' => $request->work_date,
            'hours' => $request->hours,
        ]);

        // update logged_hours in task
        $task->update([
            'logged_hours' => $totalLogged + $request->hours,
        ]);

        return back()->with('success', 'Work log added');
    }
}
