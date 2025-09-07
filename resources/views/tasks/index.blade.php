@extends('layouts.app')
@section('content')
    <h1>Your Tasks</h1>
    <a href="{{ route('tasks.create') }}">+ Add Task</a>
    <ul>
        @forelse($tasks as $task)
            <li>
                <strong>{{ $task->title }}</strong> - {{ $task->status }} - due: {{ $task->due_date ?? 'N/A' }}
                <a href="{{ route('tasks.show', $task) }}">View</a>
                <a href="{{ route('tasks.edit', $task) }}">Edit</a>
                <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline">@csrf @method('DELETE')<button type="submit">Delete</button></form>
            </li>
        @empty
            <li>No tasks yet.</li>
        @endforelse
    </ul>
@endsection
