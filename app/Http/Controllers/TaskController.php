<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with('employee')->paginate(10);

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        $employees = User::role('Employee')->get();

        return view('tasks.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:users,id',
            'deadline' => 'required|date',
        ]);

        Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'assigned_to' => $validated['assigned_to'],
            'status' => 'Pending',
            'deadline' => $validated['deadline'],
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully');
    }

    public function updateStatus(Task $task, Request $request)
    {
        if ($task->assigned_to !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:Pending,In Progress,Completed',
        ]);

        $task->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status updated');
    }

    public function destroy(Task $task)
    {
        if ($task->workLogs()->exists()) {
            return back()->with('error', 'Cannot delete task with work logs');
        }

        if ($task->status === 'Completed') {
            return back()->with('error', 'Completed task cannot be deleted');
        }

        $task->delete();

        return back()->with('success', 'Task deleted successfully');
    }
}
