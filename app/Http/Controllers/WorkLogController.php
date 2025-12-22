<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\WorkLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkLogController extends Controller
{
    public function store(Request $request, Task $task)
    {
        // ✅ Authorization: only assigned employee
        if ($task->assigned_to !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'work_date' => 'required|date',
            'hours' => 'required|integer|min:1',
        ]);

        // ✅ Validation: total hours <= estimated hours
        $totalLogged = $task->workLogs()->sum('hours');

        if (($totalLogged + $request->hours) > $task->estimated_hours) {
            return back()->withErrors([
                'hours' => 'Logged hours exceed estimated hours',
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
