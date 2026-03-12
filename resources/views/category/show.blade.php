<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Details</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; margin: 2rem; background: #f8fafc; color: #0f172a; }
        h1 { margin-bottom: 1rem; }
        .card { background: #fff; padding: 1.5rem; border-radius: 12px; box-shadow: 0 10px 30px rgba(15,23,42,0.08); max-width: 600px; }
        .row { margin-bottom: 0.75rem; }
        .label { font-weight: 600; color: #475569; display: block; margin-bottom: 0.2rem; }
        .value { font-size: 1.05rem; }
        .actions { margin-top: 1rem; display: flex; gap: 0.75rem; }
        .btn { display: inline-block; padding: 0.65rem 1.1rem; border-radius: 8px; font-weight: 600; border: none; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #0f4fd7; color: #fff; }
        .btn-secondary { background: #e2e8f0; color: #0f172a; }
        .btn-danger { background: #e11d48; color: #fff; }
    </style>
</head>
<body>
<h1>Category Details</h1>

<div class="card">
    <div class="row">
        <span class="label">Name</span>
        <span class="value">{{ $category->name }}</span>
    </div>
    <div class="row">
        <span class="label">Slug</span>
        <span class="value">{{ $category->slug }}</span>
    </div>
    <div class="row">
        <span class="label">Icon</span>
        <span class="value">{{ $category->icon }}</span>
    </div>
    <div class="row">
        <span class="label">Description</span>
        <span class="value">{{ $category->description }}</span>
    </div>

    <div class="actions">
        <a class="btn btn-secondary" href="{{ route('category.index') }}">Back</a>
        <a class="btn btn-primary" href="{{ route('category.edit', $category) }}">Edit</a>
        <form action="{{ route('category.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category?');">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" type="submit">Delete</button>
        </form>
    </div>
</div>
</body>
</html>
