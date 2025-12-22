@extends('layouts.app')

@section('content')
<div class="container">

    <h2>Dashboard</h2>

    <div class="mb-4">
        <h4>Overdue Tasks: {{ $overdueTasks }}</h4>
    </div>

    <h4>Tasks Per Employee</h4>
    <table class="table table-bordered"
           data-toggle="table"
           data-search="true"
           data-pagination="true">
        <thead>
            <tr>
                <th>Employee</th>
                <th>Total Tasks</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasksPerEmployee as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->tasks_count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h4 class="mt-4">Logged Hours Per Employee</h4>
    <table class="table table-bordered"
           data-toggle="table"
           data-pagination="true">
        <thead>
            <tr>
                <th>Employee</th>
                <th>Total Hours</th>
            </tr>
        </thead>
        <tbody>
            @foreach($hoursPerEmployee as $log)
            <tr>
                <td>{{ $log->user->name }}</td>
                <td>{{ $log->total_hours }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
