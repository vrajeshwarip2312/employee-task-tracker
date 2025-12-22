<x-app-layout>
    <h2 class="text-xl font-bold mb-4">All Tasks</h2>

    <table border="1" cellpadding="8">
        <tr>
            <th>Title</th>
            <th>Assigned To</th>
            <th>Status</th>
            <th>Deadline</th>
        </tr>

        @foreach($tasks as $task)
            <tr>
                <td>{{ $task->title }}</td>
                <td>{{ $task->employee?->name }}</td>
                <td>{{ $task->status }}</td>
                <td>{{ $task->deadline }}</td>
            </tr>
        @endforeach
    </table>
</x-app-layout>
