<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        // Admin → see ALL tasks
        if (auth()->user()->hasRole('Manager')) {
            $tasks = Task::with(['employee'])->latest()->paginate(10);
        }
        // Employee → see only own tasks
        else {
            $tasks = Task::with(['employee'])
                ->where('assigned_to', auth()->id())
                ->latest()
                ->paginate(10);
        }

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
            'title' => 'required|string',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:users,id',
            'estimated_hours' => 'required|integer|min:1',
            'deadline' => 'required|date|after_or_equal:today',
        ]);

        Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'estimated_hours' => $validated['estimated_hours'],
            'deadline' => $validated['deadline'],
            'status' => 'Pending',
            'assigned_to' => $validated['assigned_to'],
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

    public function myTasks()
    {
        $tasks = Task::where('assigned_to', auth()->id())->get();

        return view('tasks.employee', compact('tasks'));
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
