<x-app-layout>

<h2 class="mb-3">Dashboard</h2>

<h4>Total Tasks per Employee</h4>
<table data-toggle="table" class="table table-bordered">
<thead>
<tr>
    <th>Name</th>
    <th>Total Tasks</th>
</tr>
</thead>
<tbody>
@foreach($tasksPerEmployee as $user)
<tr>
    <td>{{ $user->name }}</td>
    <td>{{ $user->assigned_tasks_count }}</td>
</tr>
@endforeach
</tbody>
</table>

<hr>

<h4>Total Logged Hours per Employee</h4>
<table data-toggle="table" class="table table-bordered">
<thead>
<tr>
    <th>Name</th>
    <th>Total Hours</th>
</tr>
</thead>
<tbody>
@foreach($hoursPerEmployee as $row)
<tr>
    <td>{{ $row->user?->name ?? 'N/A' }}</td>
    <td>{{ $row->total_hours }}</td>
</tr>
@endforeach
</tbody>
</table>

<hr>

<h4>Overdue Tasks</h4>
<p><b>{{ $overdueTasks }}</b></p>

</x-app-layout>
