@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">تفاصيل المهمة</h1>

    <div class="card p-4 shadow-sm">
        <h3>{{ $task->title }}</h3>
        <p><strong>الوصف:</strong> {{ $task->description ?? '—' }}</p>
        <p><strong>الحالة:</strong> 
            @if($task->status == 'pending')
                <span class="badge bg-warning text-dark">قيد الانتظار</span>
            @else
                <span class="badge bg-success">منجز</span>
            @endif
        </p>
        <p><strong>تاريخ الاستحقاق:</strong> {{ $task->due_date }}</p>
    </div>

    <div class="mt-4">
        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-warning">تعديل</a>
        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger"
                onclick="return confirm('هل أنت متأكد من حذف هذه المهمة؟')">حذف</button>
        </form>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">رجوع للقائمة</a>
    </div>
</div>
@endsection
