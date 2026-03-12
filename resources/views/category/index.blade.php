<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; margin: 2rem; background: #f8fafc; color: #0f172a; }
        h1 { margin-bottom: 1rem; }
        a { color: #0f4fd7; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .btn { display: inline-block; padding: 0.5rem 0.9rem; border-radius: 6px; font-weight: 600; }
        .btn-primary { background: #0f4fd7; color: #fff; }
        .btn-secondary { background: #e2e8f0; color: #0f172a; }
        .btn-danger { background: #e11d48; color: #fff; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; background: #fff; }
        th, td { padding: 0.75rem; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #f1f5f9; font-weight: 600; }
        .flash { padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1rem; background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .actions { display: flex; gap: 0.5rem; align-items: center; }
        .empty { padding: 1rem; background: #fff; border: 1px dashed #cbd5e1; border-radius: 8px; }
    </style>
</head>
<body>
<h1>Categories</h1>

<a class="btn btn-primary" href="{{ route('category.create') }}">+ New Category</a>

@if($categories->isEmpty())
    <div class="empty">No categories yet.</div>
@else
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Slug</th>
                <th>Icon</th>
                <th>Description</th>
                <th style="width: 220px;">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->slug }}</td>
                <td>{{ $category->icon }}</td>
                <td>{{ $category->description }}</td>
                <td>
                    <div class="actions">
                        <a class="btn btn-secondary" href="{{ route('category.show', $category) }}">View</a>
                        <a class="btn btn-secondary" href="{{ route('category.edit', $category) }}">Edit</a>
                        <form action="{{ route('category.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif
</body>
</html>
