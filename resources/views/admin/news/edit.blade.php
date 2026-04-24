<!DOCTYPE html>
<html>
<head>
    <title>Edit News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="fw-bold">✏️ Edit News</h2>

    <form action="/admin/news/update/{{ $news->id }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ $news->title }}">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ $news->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <select name="category" class="form-control">
                <option value="Technology" {{ $news->category == 'Technology' ? 'selected' : '' }}>Technology</option>
                <option value="Business" {{ $news->category == 'Business' ? 'selected' : '' }}>Business</option>
                <option value="Lifestyle" {{ $news->category == 'Lifestyle' ? 'selected' : '' }}>Lifestyle</option>
            </select>
        </div>

        <button class="btn btn-success">Update</button>
        <a href="/admin/news" class="btn btn-secondary">Back</a>

    </form>

</div>

</body>
</html>