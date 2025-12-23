<x-app-layout>

<h2 class="mb-3">Tasks</h2>

<table data-toggle="table" class="table table-bordered">
<thead>
<tr>
    <th>Title</th>
    <th>Assigned To</th>
    <th>Status</th>
    <th>Deadline</th>
</tr>
</thead>
<tbody>
@foreach($tasks as $task)
<tr>
    <td>{{ $task->title }}</td>
    <td>{{ $task->employee->name ?? 'N/A' }}</td>
    <td>{{ $task->status }}</td>
    <td>{{ $task->deadline }}</td>
</tr>
@endforeach
</tbody>
</table>

{{ $tasks->links() }}

</x-app-layout>
