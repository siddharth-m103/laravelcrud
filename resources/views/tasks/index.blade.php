<!DOCTYPE html>
<html>
<head>
    <title>Laravel CRUD App</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f5f6fa;
        }
        .card{
            border-radius:15px;
        }
        .task-card{
            transition:0.3s;
        }
        .task-card:hover{
            transform:scale(1.01);
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <h2 class="text-center mb-4">📝 Task CRUD App</h2>

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- Add Task Form -->
    <div class="card shadow p-4 mb-4">
        <h4>Add New Task</h4>

        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf

            <input type="text"
                   name="title"
                   class="form-control mb-2"
                   placeholder="Task title">

            <textarea name="description"
                      class="form-control mb-2"
                      placeholder="Description"></textarea>

            <button type="submit" class="btn btn-primary w-100">
                ➕ Add Task
            </button>
        </form>
    </div>

    <!-- Show Tasks -->
    <h4 class="mb-3">📋 All Tasks</h4>

    @foreach($tasks as $task)
        <div class="card task-card shadow-sm p-3 mb-3">

            <h5>{{ $task->title }}</h5>

            <p class="text-muted">{{ $task->description }}</p>

            <div class="d-flex gap-2">

                <!-- Edit -->
                <a href="{{ route('tasks.edit', $task->id) }}"
                   class="btn btn-warning btn-sm">
                    ✏️ Edit
                </a>

                <!-- Delete -->
                <form action="{{ route('tasks.destroy', $task->id) }}"
                      method="POST">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete this task?')">
                        ❌ Delete
                    </button>
                </form>

            </div>

        </div>
    @endforeach

</div>

</body>
</html>