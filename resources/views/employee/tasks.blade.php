<x-app-layout>
<h2>My Tasks</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Title</th>
        <th>Status</th>
        <th>Deadline</th>
        <th>Action</th>
    </tr>

@foreach($tasks as $task)
<tr>
    <td>{{ $task->title }}</td>
    <td>{{ $task->status }}</td>
    <td>{{ $task->deadline }}</td>
    <td>
        @if($task->status !== 'Completed')
            <form method="POST" action="{{ route('tasks.updateStatus',$task) }}">
                @csrf
                @method('PATCH')
                <select name="status">
                    <option>Pending</option>
                    <option>In Progress</option>
                    <option>Completed</option>
                </select>
                <button type="submit">Update</button>
            </form>
        @endif
    </td>
</tr>
@endforeach
</table>
</x-app-layout>
