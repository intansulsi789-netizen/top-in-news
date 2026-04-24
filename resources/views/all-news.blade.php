<!DOCTYPE html>
<html>
<head>
    <title>All News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="fw-bold mb-4">All News</h2>

    <a href="/top-news" class="btn btn-secondary mb-3">← Back</a>

    <div class="row">
    @foreach($news as $item)
        <div class="col-4 mb-4">
            <a href="/detail-news/{{ $item->id }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm border-0">
                    <img src="https://picsum.photos/400/200?random={{ $item->id }}" class="card-img-top">
                    <div class="card-body">
                        <span class="badge bg-danger mb-2">{{ $item->type }}</span>
                        <span class="badge bg-dark ms-1">{{ $item->category }}</span>
                        <h6>{{ $item->title }}</h6>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="mt-4">
    {{ $news->links('pagination::bootstrap-5') }}
</div>

</div>

</body>
</html>