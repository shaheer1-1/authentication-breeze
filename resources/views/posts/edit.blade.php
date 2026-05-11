<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users List</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #4e73df, #224abe);
            color: white;
            padding: 20px;
        }

        .table th {
            background-color: #f8f9fc;
        }

        .table tbody tr:hover {
            background-color: #f1f3f8;
            transition: 0.3s;
        }

        .container {
            margin-top: 60px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card shadow-lg">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Users List</h2>

                <a href="{{ route('posts.create') }}" class="btn btn-light btn-sm">
                    Edit User
                </a>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="user" class="form-label">User</label>
                            <select class="form-select" id="user" name="user_id" required>
                                <option value="">Select User</option>
                                @foreach ($user as $u)
                                    <option value="{{ $u->id }}"
                                        {{ $post->user_id == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                                @endforeach
                        </div>
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title"
                                value="{{ $post->title }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label">Content</label>
                            <textarea class="form-control" id="content" name="content" rows="3" required>{{ $post->content }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            @if ($post->image)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $post->image) }}" alt="Post Image" width="150"
                                        class="rounded border">
                                </div>
                            @endif
                            <input type="file" class="form-control" id="image" name="image"
                                value="{{ $post->image }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>


                </div>

                </table>
            </div>

        </div>
    </div>
    </div>

</body>

</html>
