<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
    <div class="container">
        <div class="card mt-5">
            <h4>Add Tasks</h4>
        </div>
        <a href="{{route('tasks.index')}}" class="btn btn-info mb-3 mt-3">Back</a>
        <form action="{{route('tasks.store')}}" method="POST">
            @csrf
            <div class="mt-2">
                <label for="title" class="form-label">Title:</label>
                <input type="text" name="title" id="title" class="form-control" placeholder="Enter Task Title"
                    value="{{ old('title') }}">
                @error("title")
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            <div class="mt-2">
                <label for="description" class="form-label">Description:</label>
                <textarea name="description" id="description" class="form-control" rows="4"
                    placeholder="Enter Task Description (optional)">{{ old('description') }}</textarea>
                @error("description")
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>


            <div class="mt-2">
                <button type="submit" class="btn btn-success btn-sm">Submit</button>
            </div>
        </form>

    </div>
</body>

</html>