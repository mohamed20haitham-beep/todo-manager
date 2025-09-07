@extends('layouts.app')
@section('content')
    <h1>Create Task</h1>
    <form action="{{ route('tasks.store') }}" method="POST">@csrf<label>Title:</label><br><input type="text" name="title" required><br><label>Description:</label><br><textarea name="description"></textarea><br><label>Status:</label><br><select name="status"><option value="pending">Pending</option><option value="in_progress">In Progress</option><option value="completed">Completed</option></select><br><label>Due Date:</label><br><input type="date" name="due_date"><br><br><button type="submit">Save</button></form>
@endsection
