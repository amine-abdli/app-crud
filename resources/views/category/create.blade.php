<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Category</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; margin: 2rem; background: #f8fafc; color: #0f172a; }
        h1 { margin-bottom: 1rem; }
        form { display: grid; gap: 1rem; max-width: 540px; background: #fff; padding: 1.5rem; border-radius: 12px; box-shadow: 0 10px 30px rgba(15,23,42,0.08); }
        label { font-weight: 600; display: block; margin-bottom: 0.35rem; }
        input, textarea { width: 100%; padding: 0.65rem 0.75rem; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 1rem; }
        textarea { resize: vertical; min-height: 120px; }
        .actions { display: flex; gap: 0.75rem; align-items: center; }
        .btn { display: inline-block; padding: 0.65rem 1.1rem; border-radius: 8px; font-weight: 600; border: none; cursor: pointer; }
        .btn-primary { background: #0f4fd7; color: #fff; }
        .btn-secondary { background: #e2e8f0; color: #0f172a; text-decoration: none; }
    </style>
</head>
<body>
<h1>Create Category</h1>

<form action="{{ route('category.store') }}" method="POST">
    @csrf
    <div>
        <label for="name">Name</label>
        <input id="name" name="name" type="text" required>
    </div>
    <div>
        <label for="slug">Slug</label>
        <input id="slug" name="slug" type="text" required>
    </div>
    <div>
        <label for="icon">Icon</label>
        <input id="icon" name="icon" type="text">
    </div>
    <div>
        <label for="description">Description</label>
        <textarea id="description" name="description"></textarea>
    </div>
    <div class="actions">
        <button class="btn btn-primary" type="submit">Save</button>
        <a class="btn btn-secondary" href="{{ route('category.index') }}">Cancel</a>
    </div>
</form>
</body>
</html>
