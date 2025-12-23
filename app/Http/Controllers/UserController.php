<?php

namespace App\Http\Controllers;

class UserController extends Controller
{
    public function destroy(User $user)
    {
        if ($user->assignedTasks()->count() > 0) {
            return back()->withErrors('User has assigned tasks.');
        }

        $user->delete();

        return back()->with('success', 'User deleted successfully.');

        if ($user->tasks()->exists()) {
            return back()->with('error', 'User has assigned tasks');
        }

    }
}
