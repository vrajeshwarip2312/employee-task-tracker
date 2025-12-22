<?php

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('employee cannot log more than remaining hours', function () {

    // create employee user with role
    $employee = User::factory()->create();
    $employee->assignRole('Employee');

    $this->actingAs($employee);

    // create task assigned to employee
    $task = Task::factory()->create([
        'assigned_to' => $employee->id,
        'estimated_hours' => 5,
        'logged_hours' => 4,
        'status' => 'In Progress',
    ]);

    // try to log more than remaining (1 hour remaining)
    $response = $this->post(
        route('worklogs.store', $task),
        [
            'hours' => 3,
            'work_date' => now()->toDateString(),
        ]
    );

    // expect forbidden
    $response->assertStatus(403);
});
