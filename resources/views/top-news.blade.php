<!DOCTYPE html>
<html>
<head>
    <title>Top in News - Evolution News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .card:hover {
            transform: scale(1.02);
            transition: 0.3s;
        }

        .card img {
            height: 200px;
            object-fit: cover;
            transition: 0.3s;
        }

        .card:hover img {
            transform: scale(1.05);
        }
        .card-body h6 {
           line-height: 1.4;
        }

        .card-body small {
           font-size: 12px;
        }

        .hero-card img {
            height: 350px;
            object-fit: cover;
            border-radius: 10px;
        }

        .hover-card:hover {
            transform: translateY(-5px);
            transition: 0.3s;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .hover-card {
            transition: 0.2s;
        }


        .row-equal {
            display: flex;
            align-items: stretch;
        }

        .col-equal {
            display: flex;
            flex-direction: column;
        }
        
         .badge-trending {
                background: #ff9800;
                color: black;
                font-size: 11px;
                padding: 3px 8px;
                border-radius: 4px;
                font-weight: bold;
                display: inline-block;

            
        }
         .sticky-sidebar {
               position: sticky;
               top: 80px; /* jarak dari navbar */
        }
        body.dark-mode {
              background-color: #121212 !important;
              color: #e0e0e0 !important;
        }
        .dark-mode .card {
              background-color: #1e1e1e !important;
              color: #e0e0e0 !important;
         
        }

        
        .dark-mode .navbar {
            background-color: #000 !important;
        }

        .dark-mode .text-muted {
            color: #aaa !important;
        }
        .dark-mode .card-body {
           background-color: #1e1e1e !important;
        }

        .dark-mode a {
           color: #e0e0e0 !important;
        }

        .dark-mode .bg-danger {
           background-color: #8b0000 !important;
        }
        .live-blink {
            background: red;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            animation: blink 1s infinite;

            display: inline-block;
            line-height: 1;
            vertical-align: middle;
        }
        
        
        .trending-sticky {
           position: sticky;
           top: 110px; /* jarak dari atas (biar tidak nabrak navbar + breaking news) */
           align-self: flex-start;
           border-left: 2px solid red;


        }
        

         @keyframes blink {
             0% { opacity: 1; }
             50% { opacity: 0.3; }
            100% { opacity: 1; }
        }
           

        @media (max-width: 768px) {
         .row-equal {
                display: block;
            }

        .hero-card img {
                height: 250px !important;
            }
            
        }
    </style>
</head>
<script>
      
    function toggleDarkMode() {
    document.body.classList.toggle('dark-mode');

    if (document.body.classList.contains('dark-mode')) {
        localStorage.setItem('theme', 'dark');
    } else {
        localStorage.setItem('theme', 'light');
    }
    }

    let page = 1;
    let loading = false;

    window.addEventListener('scroll', () => {

    if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 200) {

        if (!loading) {
            loading = true;
            page++;

            document.getElementById('loading').style.display = 'block';

            fetch('/top-news?page=' + page)
                .then(res => res.text())
                .then(data => {

                    let parser = new DOMParser();
                    let doc = parser.parseFromString(data, 'text/html');

                    let items = doc.querySelectorAll('#news-container > .col-md-4');

                    let container = document.getElementById('news-container');

                    items.forEach(el => {
                        container.appendChild(el);
                    });

                    loading = false;
                    document.getElementById('loading').style.display = 'none';
                });
        }
    }
});

window.onload = function () {
    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark-mode');
    }
};

</script>

     
    <body>
    </html>

    

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <!-- BRAND -->
        <a class="navbar-brand fw-bold" href="/top-news">
            Evolution News
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <!-- HOME -->
                <li class="nav-item">
                    <a class="nav-link active" href="/top-news">Home</a>
                </li>

                <!-- SECTIONS (MEGA MENU STYLE) -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        Sections
                    </a>

                    <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="/category/Technology">Technology</a></li>
                        <li><a class="dropdown-item" href="/category/Business">Business</a></li>
                        <li><a class="dropdown-item" href="/category/Lifestyle">Lifestyle</a></li>
                        <li><a class="dropdown-item" href="/category/Sports">Sports</a></li>
                        <li><a class="dropdown-item" href="/category/Health">Health</a></li>

                    </ul>
                </li>

                <!-- LIVE -->
                <li class="nav-item">
                    <a class="nav-link fw-bold live-blink " href="/live">
                        🔴 Live
                    </a>
                </li>

                <!-- TRENDING -->
                <li class="nav-item">
                    <a class="nav-link" href="/trending">
                        🔥 Trending
                    </a>
                </li>

                <!-- ALL NEWS -->
                <li class="nav-item">
                    <a class="nav-link" href="/all-news">
                        All News
                    </a>
                </li>

            </ul>

            <!-- DARK MODE BUTTON -->
            <button onclick="toggleDarkMode()" class="btn btn-sm btn-outline-light ms-2">
                🌙 Dark
            </button>

        </div>
    </div>
</nav>



<!-- 🔥 BREAKING NEWS BAR -->
<div class="bg-danger text-white py-2 overflow-hidden">

    <div class="container d-flex">

        <strong class="me-3">BREAKING NEWS:</strong>

        <div style="white-space:nowrap; overflow:hidden; width:100%;">
            <marquee behavior="scroll" direction="left" scrollamount="6">
             @foreach($breaking as $item)
            🔴 {{ $item->title }} |
            @endforeach
           </marquee>
    </div>
    
  </div>

</div>

<div class="container mt-5">

    <!-- HEADER -->
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">🔥 Top in News</h2>
        <a href="/all-news" class="text-danger fw-bold">View All →</a>
       </div>

       <p class="text-muted">Breaking updates and trending stories worldwide</p>
       
    <div id="news-container" class="row mt-4">
    <!-- SEARCH -->
    <form action="/top-news" method="GET" class="mb-4">
        <div class="row g-2">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search news..."
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">All Category</option>
                    <option value="Technology" {{ request('category')=='Technology' ? 'selected' : '' }}>Technology</option>
                    <option value="Business" {{ request('category')=='Business' ? 'selected' : '' }}>Business</option>
                    <option value="Lifestyle" {{ request('category')=='Lifestyle' ? 'selected' : '' }}>Lifestyle</option>
                </select>
            </div>

            <div class="col-md-2">
                <button class="btn btn-danger w-100">🔍 Search</button>
            </div>
        </div>
    </form>

    @if(request('search') || request('category'))
        <div class="alert alert-info">
            <small>
                🔍 Results for:
                <b>"{{ request('search') }}"</b>
                @if(request('category'))
                    in <b>{{ request('category') }}</b>
                @endif
            </small>
        </div>
    @endif


    <!-- ================= HERO + TRENDING ================= -->
    <div class="row row-equal">

        <!-- HERO SECTION -->
    <div class="col-md-8 col-equal">

    @if($hero)
    <div class="row g-2">

    <!-- MAIN HERO -->
    <div class="col-md-7">
        <a href="/detail-news/{{ $hero->id }}" class="text-decoration-none text-dark">

            <div class="card border-0 shadow-lg hero-card">

                <img src="https://picsum.photos/900/500?random={{ $hero->id }}">

                <div class="card-body">

                    @if($hero->is_live)
                        <span class="live-blink">🔴 LIVE</span>
                    @endif

                    @if($hero->is_trending)
                        <span class="badge bg-warning text-dark">🔥 TRENDING</span>
                    @endif

                    <h4 class="fw-bold mt-2">
                        {{ $hero->title }}
                    </h4>

                    <p class="text-muted">
                        {{ Str::limit($hero->description, 120) }}
                    </p>

                </div>

            </div>

        </a>
    </div>

    <!-- SIDE SMALL NEWS -->
    <div class="col-md-5">

        @foreach($grid->take(3) as $item)

        <a href="/detail-news/{{ $item->id }}" class="text-decoration-none text-dark">

            <div class="d-flex mb-3 hover-card">

                <img src="https://picsum.photos/120/90?random={{ $item->id }}"
                     style="width:120px;height:90px;object-fit:cover;border-radius:8px;">

                <div class="ms-2">

                    @if($item->is_trending)
                        <span class="badge bg-warning text-dark">TRENDING</span>
                    @endif

                    <small class="fw-bold d-block">
                        {{ Str::limit($item->title, 60) }}
                    </small>

                    <span class="text-muted" style="font-size:12px;">
                        {{ $item->created_at->diffForHumans() }}
                    </span>

                </div>

            </div>

        </a>

        @endforeach

    </div>

</div>
@endif

</div>

        <!-- TRENDING -->
        <div class="col-md-4 col-equal trending-sticky">

            <h5 class="fw-bold mb-3">🔥 Trending</h5>

            @foreach($trending as $item)

            <a href="/detail-news/{{ $item->id }}" class="text-decoration-none text-dark">

                <div class="d-flex mb-3 hover-card">

                    <img src="https://picsum.photos/120/80?random={{ $item->id }}"
                         style="width:120px;height:80px;object-fit:cover;border-radius:8px;">

                    <div class="ms-2">

                        @if($item->is_trending)
                            <span class="badge bg-warning text-dark">TRENDING</span>
                        @endif

                        <small class="fw-bold d-block">
                            {{ Str::limit($item->title, 50) }}
                        </small>

                        <span class="text-muted" style="font-size:12px;">
                            {{ $item->created_at->diffForHumans() }}
                        </span>

                    </div>

                </div>

            </a>

            @endforeach

        </div>

    </div>
    <h5 class="fw-bold mb-3 border-start border-danger ps-2">
        📰 Latest News
        </h5>



    <!-- ================= GRID NEWS ================= -->
    <div class="row mt-4" id="news-container">

         
        @foreach($grid as $index => $item)
          {{-- 🔥 IKLAN DINAMIS (setiap 3 berita) --}}
          @if($index == 3 || $index == 8)
             <div class="col-12 mb-4 text-center">
               <small class="text-muted d-block mb-1">
                Advertisement
               </small>

                 <a href="#">
                   <img src="https://picsum.photos/900/120?random={{ $index }}"
                     style="width:100%; height:120px; object-fit:cover; border-radius:8px;">
               </a>
                   
         </div>
         @endif
            

            <!-- CARD NEWS -->
            <div class="col-md-4 col-sm-6 mb-4">

                <a href="/detail-news/{{ $item->id }}" class="text-decoration-none text-dark">

                    <div class="card border-0 shadow-sm hover-card">

                        <img src="https://picsum.photos/400/250?random={{ $item->id }}">

                        <div class="card-body">

                            @if($item->is_live)
                                <span class="live-blink">LIVE</span>
                            @endif

                            @if($item->is_trending)
                                <span class="badge-trending">TRENDING</span>
                            @endif

                            <h6 class="fw-bold mt-2">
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
        <div id="loading" class="text-center my-4" style="display:none;">
         <div class="spinner-border text-danger"></div>
         <p class="text-muted mt-2">Loading more news...</p>
       </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>