<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories | CampusFind</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f3ff;
            color: #333;
        }
        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }
        .header, .panel {
            background: white;
            padding: 24px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        h1 { margin: 0 0 8px; }
        h2 { margin-top: 0; }
        a, button {
            display: inline-block;
            padding: 10px 16px;
            border: 0;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }
        .back { background: #eee9ff; color: #5b21b6; }
        .primary { background: #6d4aff; color: white; }
        .edit { background: #e0e7ff; color: #3730a3; }
        .delete { background: #fee2e2; color: #b91c1c; }
        input, textarea {
            width: 100%;
            padding: 11px;
            margin: 7px 0 15px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font: inherit;
        }
        textarea { min-height: 75px; resize: vertical; }
        label { font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th, td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            text-align: left;
            vertical-align: top;
        }
        th { background: #f8f7ff; }
        .alert {
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 15px;
        }
        .success { background: #dcfce7; color: #166534; }
        .error { background: #fee2e2; color: #991b1b; }
        .actions { display: flex; gap: 7px; flex-wrap: wrap; }
        .inline { display: inline; }
        @media(max-width:650px) {
            .container { padding: 12px; margin: 15px auto; }
            table { font-size: 13px; }
            th, td { padding: 8px; }
        }
    </style>
</head>
<body>
<div class="container">

    <div class="header">
        <div>
            <h1>Categories</h1>
            <p>Manage CampusFind item categories.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="back">Back to Dashboard</a>
    </div>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(auth()->user()->role === 'admin')
        <div class="panel">
            <h2>Add New Category</h2>
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <label for="name">Category Name</label>
                <input type="text" id="name" name="name"
                       value="{{ old('name') }}" required>

                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description') }}</textarea>

                <button type="submit" class="primary">Add Category</button>
            </form>
        </div>
    @endif

    <div class="panel">
        <h2>Category List</h2>

        @if($categories->isEmpty())
            <p>No categories found.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Description</th>
                        @if(auth()->user()->role === 'admin')
                            <th>Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->description ?: 'No description' }}</td>

                            @if(auth()->user()->role === 'admin')
                                <td>
                                    <div class="actions">
                                        <form action="{{ route('categories.update', $category) }}"
                                              method="POST">
                                            @csrf
                                            @method('PUT')

                                            <input type="text" name="name"
                                                   value="{{ $category->name }}" required
                                                   aria-label="Category name">

                                            <textarea name="description"
                                                      aria-label="Category description">{{ $category->description }}</textarea>

                                            <button type="submit" class="edit">Update</button>
                                        </form>

                                        <form action="{{ route('categories.destroy', $category) }}"
                                              method="POST"
                                              onsubmit="return confirm('Delete this category?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="delete">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

</div>
</body>
</html>
