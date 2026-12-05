<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories | CampusFind</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f3ff;
            color: #333;
            min-height: 100vh;
        }

        .container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #4c1d95;
            margin-bottom: 8px;
        }

        .header p {
            color: #777;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 14px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }

        .panel h2 {
            color: #4c1d95;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 11px 17px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .btn-primary {
            background: #6d4aff;
            color: white;
        }

        .btn-primary:hover {
            background: #5535d5;
        }

        .btn-back {
            background: #ede9fe;
            color: #5b21b6;
        }

        .btn-update {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .btn-delete {
            background: #fee2e2;
            color: #b91c1c;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 7px;
            color: #444;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 14px;
            font-family: inherit;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #8b5cf6;
        }

        textarea {
            min-height: 85px;
            resize: vertical;
        }

        .alert {
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th,
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f5f3ff;
            color: #4c1d95;
        }

        tr:hover td {
            background: #faf9ff;
        }

        .category-number {
            font-weight: bold;
            color: #6d4aff;
        }

        .actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-width: 180px;
        }

        .actions form {
            width: 100%;
        }

        .actions input,
        .actions textarea {
            margin-bottom: 8px;
        }

        .empty-state {
            text-align: center;
            padding: 35px;
            color: #777;
        }

        .description {
            color: #666;
            line-height: 1.5;
        }

        @media (max-width: 600px) {
            .container {
                margin: 15px auto;
                padding: 12px;
            }

            .panel {
                padding: 17px;
            }

            .header {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- PAGE HEADER -->
    <div class="header">
        <div>
            <h1>CampusFind Categories</h1>
            <p>Browse and manage item categories.</p>
        </div>

        <a href="{{ route('dashboard') }}" class="btn btn-back">
            Back to Dashboard
        </a>
    </div>


    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    <!-- VALIDATION ERRORS -->
    @if($errors->any())
        <div class="alert alert-error">
            <strong>Please check the following:</strong>

            <ul style="margin: 10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <!-- ADD CATEGORY FORM - ADMIN ONLY -->
    @if(auth()->user()->role === 'admin')

        <div class="panel">
            <h2>Add New Category</h2>

            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <label for="name">Category Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter category name"
                    maxlength="255"
                    required
                >

                <label for="description">Description</label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Enter category description"
                >{{ old('description') }}</textarea>

                <button type="submit" class="btn btn-primary">
                    + Add Category
                </button>
            </form>
        </div>

    @endif


    <!-- CATEGORY TABLE -->
    <div class="panel">

        <h2>Category List</h2>

        @if($categories->isEmpty())

            <div class="empty-state">
                <h3>No Categories Found</h3>
                <p>There are currently no categories available.</p>
            </div>

        @else

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Category Name</th>
                            <th>Description</th>

                            @if(auth()->user()->role === 'admin')
                                <th>Actions</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($categories as $category)

                            <tr>
                                <td class="category-number">
                                    {{ $category->id }}
                                </td>

                                <td>
                                    <strong>{{ $category->name }}</strong>
                                </td>

                                <td class="description">
                                    {{ $category->description ?: 'No description available.' }}
                                </td>


                                <!-- ADMIN ACTIONS -->
                                @if(auth()->user()->role === 'admin')

                                    <td>
                                        <div class="actions">

                                            <!-- UPDATE CATEGORY -->
                                            <form
                                                action="{{ route('categories.update', $category) }}"
                                                method="POST"
                                            >
                                                @csrf
                                                @method('PUT')

                                                <label>Category Name</label>

                                                <input
                                                    type="text"
                                                    name="name"
                                                    value="{{ $category->name }}"
                                                    maxlength="255"
                                                    required
                                                >

                                                <label>Description</label>

                                                <textarea
                                                    name="description"
                                                >{{ $category->description }}</textarea>

                                                <button
                                                    type="submit"
                                                    class="btn btn-update"
                                                >
                                                    Update
                                                </button>
                                            </form>


                                            <!-- DELETE CATEGORY -->
                                            <form
                                                action="{{ route('categories.destroy', $category) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this category?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn btn-delete"
                                                >
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                @endif

                            </tr>

                        @endforeach

                    </tbody>
                </table>

            </div>

        @endif

    </div>

</div>

</body>
</html>
