<!DOCTYPE html>
<html>
<head>
    <title>Admin News List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">
        <h2 class="fw-bold">📰 Admin News</h2>

        <a href="/admin/news/create" class="btn btn-primary">
            + Create News
        </a>
    </div>

    <table class="table table-bordered table-striped">

        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Category</th>
                <th>Views</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($news as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ Str::limit($item->title, 40) }}</td>
                <td>{{ $item->category }}</td>
                <td>{{ $item->views }}</td>

                <td>
                    @if($item->status == 'draft')
                        <span class="badge bg-secondary">Draft</span>
                    @else
                        <span class="badge bg-success">Published</span>
                    @endif
                </td>

                <td>
                    <a href="/admin/news/edit/{{ $item->id }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="/admin/news/delete/{{ $item->id }}" method="POST" style="display:inline;">
                     @csrf
                     <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau delete?')">
                     Delete
                    </button>
                    </form>
                    <form action="/admin/news/toggle/{{ $item->id }}" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-sm {{ $item->status == 'draft' ? 'btn-success' : 'btn-secondary' }}">
                    {{ $item->status == 'draft' ? 'Publish' : 'Unpublish' }}
                    </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>

    {{ $news->links('pagination::bootstrap-5') }}

</div>

</body>
</html>