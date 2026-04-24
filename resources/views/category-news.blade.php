<!DOCTYPE html>
<html>
<head>
    <title>Category: {{ $name }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .hover-card {
            transition: 0.3s;
        }

        .hover-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .hero-img {
            height: 350px;
            object-fit: cover;
            width: 100%;
        }
    </style>
</head>
<body>

<div class="container mt-4">

    <!-- HEADER CATEGORY -->
    <h2 class="fw-bold mb-3">
        🗂 Category: {{ $name }}
    </h2>

    <div class="row">

        <!-- HERO -->
        <div class="col-md-8">

            @if($hero)
            <a href="/detail-news/{{ $hero->id }}" class="text-decoration-none text-dark">

                <div class="card border-0 shadow-lg mb-3">

                    <img src="https://picsum.photos/900/450?random={{ $hero->id }}"
                         class="hero-img">

                    <div class="card-body">

                        <h3 class="fw-bold">{{ $hero->title }}</h3>

                        <p class="text-muted">
                            {{ Str::limit($hero->description, 150) }}
                        </p>

                    </div>

                </div>

            </a>
            @endif

        </div>

        <!-- SIDEBAR -->
        <div class="col-md-4">

            <h5 class="fw-bold">🔥 Trending in {{ $name }}</h5>

            @foreach($sidebar as $item)

            <a href="/detail-news/{{ $item->id }}" class="text-decoration-none text-dark">

                <div class="d-flex mb-3 hover-card">

                    <img src="https://picsum.photos/120/80?random={{ $item->id }}"
                         style="width:120px;height:80px;object-fit:cover;border-radius:8px;">

                    <div class="ms-2">
                        <small class="fw-bold">
                            {{ Str::limit($item->title, 50) }}
                        </small><br>

                        <span class="text-muted" style="font-size:12px;">
                            {{ $item->created_at->diffForHumans() }}
                        </span>
                    </div>

                </div>

            </a>

            @endforeach

        </div>

    </div>

    <!-- GRID NEWS -->
    <div class="row mt-4">

        @foreach($news->skip(5) as $item)
        <div class="col-md-4 mb-4">

            <a href="/detail-news/{{ $item->id }}" class="text-decoration-none text-dark">

                <div class="card border-0 shadow-sm hover-card">

                    <img src="https://picsum.photos/400/250?random={{ $item->id }}"
                         class="card-img-top">

                    <div class="card-body">

                        <h6 class="fw-bold">
                            {{ Str::limit($item->title, 60) }}
                        </h6>

                        <small class="text-muted">
                            {{ $item->created_at->diffForHumans() }}
                        </small>

                    </div>

                </div>

            </a>

        </div>
        @endforeach

    </div>

</div>

</body>
</html>