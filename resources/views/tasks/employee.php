<x-app-layout>

<h2>My Tasks</h2>

@foreach($tasks as $task)
<div style="border:1px solid #ccc; padding:10px; margin-bottom:15px;">

<h4>{{ $task->title }}</h4>
<p>Status: {{ $task->status }}</p>
<p>Estimated: {{ $task->estimated_hours }} hrs</p>
<p>Logged: {{ $task->logged_hours }} hrs</p>

@if($task->logged_hours < $task->estimated_hours)

<form method="POST" action="{{ route('worklogs.store', $task) }}">
@csrf

<input type="date" name="work_date" required>
<input type="number" name="hours" placeholder="Hours" required>

<button type="submit">Add Work</button>
</form>

@endif

</div>
@endforeach

</x-app-layout>
