@foreach($news as $item)
<div class="col-md-4 mb-4">
    <a href="/detail-news/{{ $item->id }}" class="text-dark text-decoration-none">

        <div class="card">
            <img src="https://picsum.photos/400/250?random={{ $item->id }}">
            <div class="card-body">
                <h6>{{ $item->title }}</h6>
                <small>{{ $item->created_at->diffForHumans() }}</small>
            </div>
        </div>

    </a>
</div>
@endforeach