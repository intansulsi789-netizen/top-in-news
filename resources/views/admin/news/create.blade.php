<!DOCTYPE html>
<html>
<head>
    <title>Create News</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="fw-bold">📝 Create News (CMS Writer)</h2>

    <form action="/admin/news/store" method="POST">
        @csrf

        <!-- TITLE -->
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <!-- DESCRIPTION -->
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" rows="6" class="form-control" required></textarea>
        </div>

        <!-- CATEGORY -->
        <div class="mb-3">
            <label>Category</label>
            <select name="category" class="form-control" required>
                <option value="Technology">Technology</option>
                <option value="Business">Business</option>
                <option value="Lifestyle">Lifestyle</option>
            </select>
        </div>

        <!-- BUTTON -->
        <button class="btn btn-primary">
            💾 Save Draft
        </button>

        <a href="/admin/news" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

</body>
</html>