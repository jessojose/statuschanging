<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <div class="card mt-5 p-3">
            <h4>Edit Task</h4>
        </div>

        <a href="{{ route('tasks.index') }}" class="btn btn-info mb-3 mt-3">Back</a>

        <form action="{{ route('tasks.update', $task->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mt-2">
                <label for="title">Title:</label>
                <input type="text" name="title" class="form-control" placeholder="Enter Task Title"
                    value="{{ old('title', $task->title) }}">
                @error('title')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mt-2">
                <label for="description">Description:</label>
                <textarea name="description" class="form-control" rows="4"
                    placeholder="Enter Task Description">{{ old('description', $task->description) }}</textarea>
                @error('description')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mt-2">
                <label for="status">Status:</label>
                <select name="status" class="form-select">
                    <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="in-progress" {{ $task->status == 'in-progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-success btn-sm">Update Task</button>
            </div>
        </form>
    </div>
</body>

</html>