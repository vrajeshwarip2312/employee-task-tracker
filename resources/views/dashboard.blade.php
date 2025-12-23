<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white p-4 mb-6 shadow rounded">
            You're logged in!
        </div>

        <h4 class="mt-4">Tasks per Employee</h4>
        <table data-toggle="table" class="table table-bordered mt-2">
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

        <h4 class="mt-4">Hours per Employee</h4>
        <table data-toggle="table" class="table table-bordered mt-2">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Total Hours</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hoursPerEmployee as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->work_logs_sum_hours ?? 0 }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            <h4>Overdue Tasks</h4>
            <p><b>{{ $overdueTasks }}</b></p>
        </div>

    </div>
</x-app-layout>
