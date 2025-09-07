@extends('layouts.app')
@section('content')
    <h1>Edit Task</h1>
    <form action="{{ route('tasks.update', $task) }}" method="POST">@csrf @method('PUT')<label>Title:</label><br><input type="text" name="title" value="{{ $task->title }}" required><br><label>Description:</label><br><textarea name="description">{{ $task->description }}</textarea><br><label>Status:</label><br><select name="status"><option value="pending" {{ $task->status=='pending' ? 'selected' : '' }}>Pending</option><option value="in_progress" {{ $task->status=='in_progress' ? 'selected' : '' }}>In Progress</option><option value="completed" {{ $task->status=='completed' ? 'selected' : '' }}>Completed</option></select><br><label>Due Date:</label><br><input type="date" name="due_date" value="{{ $task->due_date }}"><br><br><button type="submit">Update</button></form>
@endsection
