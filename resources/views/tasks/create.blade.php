<x-app-layout>

<h2>Create Task</h2>

<form method="POST" action="{{ route('tasks.store') }}">
@csrf

<input type="text" name="title" placeholder="Title" required><br><br>

<textarea name="description" placeholder="Description" required></textarea><br><br>

<input type="number" name="estimated_hours" placeholder="Estimated Hours" required><br><br>

<input type="date" name="deadline" required><br><br>

<select name="assigned_to" required>
    <option value="">Assign Employee</option>
    @foreach($employees as $emp)
        <option value="{{ $emp->id }}">{{ $emp->name }}</option>
    @endforeach
</select><br><br>



<button type="submit">Create Task</button>
</form>

</x-app-layout>
