<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container">
            <a class="navbar-brand" href="#">Task Management</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('logout') }}">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <h5 class="mb-0">Task List</h5>
                <a href="{{ route('tasks.create') }}" class="btn btn-success btn-sm mt-2 mt-md-0">Add Task</a>
            </div>

            <div class="card-body">
                <form method="GET" action="{{ route('tasks.index') }}" class="row g-2 mb-4">
                    <div class="col-md-5">
                        <input type="text" name="search" class="form-control" placeholder="Search by title..."
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-md-4">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="in-progress" {{ request('status') == 'in-progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Reset</a>
                    </div>
                </form>
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th width="60">ID</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th width="180">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                        <tr>
                            <!-- <td>{{ $task->id }}</td> -->
                            <td>{{ $loop->iteration + ($tasks->currentPage() - 1) * $tasks->perPage() }}</td>
                            <td>{{ $task->title }}</td>
                            <td>{{ $task->description ?? '-' }}</td>

                            <td>
                                <form action="{{ route('tasks.updateStatus', $task->id) }}" method="POST" class="status-form">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm status-dropdown"
                                        data-id="{{ $task->id }}" data-status="{{ $task->status }}">
                                        <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}
                                            style="background-color: #ffc107; color: black;">Pending</option>
                                        <option value="in-progress" {{ $task->status == 'in-progress' ? 'selected' : '' }}
                                            style="background-color: #0d6efd; color: white;">In Progress</option>
                                        <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}
                                            style="background-color: #198754; color: white;">Completed</option>
                                    </select>
                                </form>
                            </td>
                            <td>{{ $task->created_at->format('d M Y, h:i A') }}</td>

                            <td>
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-info btn-sm">Edit</a>
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No tasks found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="d-flex justify-content-center">
                    {{ $tasks->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            function setColor(select) {
                let status = $(select).val();
                let color = '';
                if (status === 'pending') color = '#ffc107';
                else if (status === 'in-progress') color = '#0d6efd';
                else if (status === 'completed') color = '#198754';

                $(select).css({
                    'background-color': color,
                    'color': 'white',
                    'font-weight': '600',
                    'transition': 'background-color 0.3s ease'
                });
            }

            $('.status-dropdown').each(function() {
                setColor(this);
            });

            $('.status-dropdown').change(function() {
                let select = $(this);
                let taskId = select.data('id');
                let status = select.val();
                $.ajax({
                    url: '/tasks/' + taskId + '/status',
                    method: 'PATCH',
                    data: {
                        _token: '{{ csrf_token() }}',
                        status: status
                    },
                    success: function() {
                        setColor(select);
                    }
                });
            });
        });
    </script>
</body>

</html>