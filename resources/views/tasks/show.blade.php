<x-app-layout>

    <h3>{{ $task->title }}</h3>

    <p>Status: <strong>{{ $task->status }}</strong></p>
    <p>
        Logged Hours:
        {{ $task->logged_hours }} / {{ $task->estimated_hours }}
    </p>

    {{-- ✅ Success Message --}}
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    {{-- ❌ Validation Errors --}}
    @if($errors->any())
        <ul style="color:red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    {{-- ✅ Only assigned employee & not completed --}}
    @if(
        auth()->id() === $task->assigned_to &&
        $task->status !== 'Completed'
    )
        <form method="POST" action="{{ route('worklogs.store', $task) }}">
            @csrf

            <input
                type="number"
                name="hours"
                placeholder="Hours"
                min="1"
                required
            >

            <input
                type="date"
                name="work_date"
                required
            >

            <button type="submit">Log Work</button>
        </form>
    @endif

</x-app-layout>
