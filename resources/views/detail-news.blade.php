<!DOCTYPE html>
<html>
<head>
    <title>{{ $news->title }}</title>
    <meta name="description" content="{{ $news->description }}">

    <meta property="og:title" content="{{ $news->title }}">
    <meta property="og:description" content="{{ $news->description }}">
    <meta property="og:type" content="article">

    <meta property="og:image" content="https://picsum.photos/800/400?random={{ $news->id }}">
    <meta property="og:url" content="{{ url()->current() }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $news->title }}">
    <meta name="twitter:description" content="{{ $news->description }}">
    <meta name="twitter:image" content="https://picsum.photos/800/400?random={{ $news->id }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .news-img {
            width: 100%;
            height: 450px;
            object-fit: cover;
            border-radius: 10px;
        }

        .content p {
            font-size: 18px;
            line-height: 1.8;
        }

        .hover-card {
            transition: 0.3s;
        }

        .hover-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .live-blink {
           background: red;
           color: white;
           padding: 5px 10px;
           border-radius: 5px;
           font-size: 12px;
           font-weight: bold;
           animation: blink 1s infinite;
        }
        .sticky-sidebar {
           position: sticky;
           top: 80px;
        }

        @keyframes blink {
          0% { opacity: 1; }
          50% { opacity: 0.3; }
          100% { opacity: 1; }
        }
    </style>
    <script type="application/ld+json">
   {
     "@context": "https://schema.org",
     "@type": "NewsArticle",
      "headline": "{{ $news->title }}",
      "description": "{{ $news->description }}",
      "image": "https://picsum.photos/800/400?random={{ $news->id }}",
       "datePublished": "{{ $news->created_at->toIso8601String() }}",
       "author": {
       "@type": "Organization",
       "name": "Evolution News"
      },
      "publisher": {
      "@type": "Organization",
      "name": "Evolution News"
  }
}
</script>
    
</head>

<!-- 🔥 BREAKING NEWS BAR (DETAIL PAGE) -->
<marquee style="background:red;color:white;padding:5px;">
🔴 Breaking News • Global updates • AI technology • Market trends • Live reporting
</marquee>


<body>

<div class="container mt-4">

    <!-- TITLE -->
    <h1 class="fw-bold">{{ $news->title }}</h1>

    <!-- META -->
    <p class="text-muted">
        🕒 {{ $news->created_at->format('d M Y') }} |
        📂 {{ $news->category }} 
        
        <span class="badge bg-secondary ms-2">|
            👁️ {{ $news->views }} views
         </span>
    </p>

    @if($news->is_live)
        <span class="live-blink">🔴 LIVE</span>
    @endif

    @if($news->is_trending)
        <span class="badge bg-warning text-dark">TRENDING</span>
    @endif
    <div class="content">

    <hr>

    <div class="row">

        <!-- LEFT CONTENT -->
        <div class="col-md-8">

            <!-- IMAGE -->
            <img src="https://picsum.photos/1000/500?random={{ $news->id }}" class="news-img mb-3">
            <div class="my-3 text-center">
              <small class="text-muted d-block mb-1">Advertisement</small>
              <img src="https://picsum.photos/800/120" 
                 style="width:100%; height:120px; object-fit:cover; border-radius:8px;">
         </div>

            <!-- CONTENT -->
            <div class="content">
                <p>{{ $news->description }}</p>
            </div>
            <hr>

              <h5 class="fw-bold">
                💬 Comments ({{ $comments->count() }})
              </h5>

            <form method="POST" action="/comment/{{ $news->id }}">
             @csrf

              <div class="mb-3">
                 <input type="text" name="name" class="form-control" placeholder="Your name" required>
              </div>

              <div class="mb-3">
                <textarea name="comment" class="form-control" rows="3" placeholder="Write a comment..." required></textarea>
                 </div>

              <button class="btn btn-danger">Send Comment</button>
            </form>
            

   @if($comments->count() == 0)
      <p class="text-muted mt-3">Belum ada komentar. Jadilah yang pertama!</p>
    @endif

   @foreach($comments as $c)
    <div class="border p-2 mb-2 rounded">
        <strong>{{ $c->name }}</strong><br>
        <small class="text-muted">{{ $c->created_at->diffForHumans() }}</small>
        <p>{{ $c->comment }}</p>
    </div>
    @endforeach
         

        </div>

        <!-- SIDEBAR -->
        <div class="col-md-4 sticky-sidebar">

            <!-- TRENDING -->
            <h5 class="fw-bold">🔥 Trending News</h5>

            @foreach($trending as $item)
            <a href="/detail-news/{{ $item->id }}" class="text-decoration-none text-dark">

                <div class="d-flex mb-3 hover-card">

                    <img src="https://picsum.photos/120/80?random={{ $item->id }}"
                         style="width:120px;height:80px;object-fit:cover;border-radius:8px;">

                    <div class="ms-2">
                        <small class="fw-bold">
                            {{ Str::limit($item->title, 50) }}
                        </small><br>

                        <span class="text-muted" style="font-size:12px;">
                            {{ $item->created_at->diffForHumans() }}• 👁️ {{ $item->views }} views
                        </span>
                    </div>

                </div>

            </a>
            @endforeach

            <hr>

            <!-- RELATED -->
            <h5 class="fw-bold">📰 Related News</h5>

            @foreach($related as $item)
            <a href="/detail-news/{{ $item->id }}" class="text-decoration-none text-dark">

                <div class="mb-3 hover-card">

                    <img src="https://picsum.photos/400/200?random={{ $item->id }}"
                         class="img-fluid rounded mb-2">

                    <small class="fw-bold">
                        {{ Str::limit($item->title, 70) }}
                    </small>

                </div>

            </a>
            @endforeach

        </div>

    </div>

</div>

</body>
</html>