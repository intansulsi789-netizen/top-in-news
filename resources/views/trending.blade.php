<!DOCTYPE html>
<html>
<head>
    <title>Trending News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="fw-bold mb-4">🔥 Trending News</h2>

    <a href="/top-news" class="btn btn-secondary mb-3">← Back</a>

    <div class="row">
        @foreach($news as $item)
        <div class="col-md-4 mb-4">
            <a href="/detail-news/{{ $item->id }}" class="text-decoration-none text-dark">

                <div class="card shadow-sm border-0">

                    <img src="https://picsum.photos/400/200?random={{ $item->id }}" class="card-img-top">

                    <div class="card-body">

                        <span class="badge bg-warning text-dark mb-2">TRENDING</span>

                        <h6>{{ $item->title }}</h6>

                        <small class="text-muted">
                            {{ $item->created_at->diffForHumans() }}
                        </small>

                    </div>

                </div>

            </a>
        </div>
        @endforeach
    </div>

    {{ $news->links('pagination::bootstrap-5') }}

</div>

</body>
</html>