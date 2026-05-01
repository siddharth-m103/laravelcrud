@extends('layouts.app')

@section('content')

<h2 class="text-center mb-4">✏️ Edit Task</h2>

<div class="card shadow p-4">

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text"
               name="title"
               value="{{ $task->title }}"
               class="form-control mb-3"
               placeholder="Task Title">

        <textarea name="description"
                  class="form-control mb-3"
                  placeholder="Description">{{ $task->description }}</textarea>

        <button type="submit" class="btn btn-success w-100">
            💾 Update Task
        </button>

    </form>

</div>

@endsection