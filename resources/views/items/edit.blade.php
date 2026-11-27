<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item | CampusFind</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f2ff;
            color: #333;
        }

        header {
            background: white;
            padding: 20px 4%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px #00000010;
        }

        header h1 {
            color: #6856aa;
            margin: 0;
            font-size: 30px;
        }

        a {
            text-decoration: none;
        }

        .back-link {
            color: #6856aa;
            font-weight: bold;
        }

        .container {
            max-width: 850px;
            margin: 40px auto;
            padding: 35px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 5px 20px #0000000d;
        }

        h2 {
            color: #5d4a9c;
            margin-top: 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 15px;
            font-family: Arial, sans-serif;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #7562bd;
            box-shadow: 0 0 4px #7562bd55;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .current-image {
            display: block;
            max-width: 100%;
            max-height: 250px;
            object-fit: contain;
            margin: 10px 0;
            border-radius: 10px;
            background: #f5f2ff;
        }

        .help-text {
            display: block;
            margin-top: 7px;
            color: #777;
            font-size: 13px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert {
            padding: 12px;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 12px 22px;
            border: none;
            border-radius: 7px;
            background: #7562bd;
            color: white;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
        }

        .btn:hover {
            opacity: 0.9;
        }

        .btn-secondary {
            background: #777;
        }

        @media (max-width: 600px) {
            .container {
                margin: 20px;
                padding: 22px;
            }

            header h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>CampusFind</h1>

    <a href="{{ route('items.show', $item->id) }}" class="back-link">
        Back to Item Details
    </a>
</header>

<div class="container">

    <h2>Edit Item</h2>
    <p>Update the information about your lost or found item.</p>

    @if($errors->any())
        <div class="alert">
            <strong>Please correct the following errors:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('items.update', $item->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="type">Item Type</label>

            <select name="type" id="type" required>
                <option value="lost"
                    {{ old('type', $item->type) == 'lost' ? 'selected' : '' }}>
                    Lost Item
                </option>

                <option value="found"
                    {{ old('type', $item->type) == 'found' ? 'selected' : '' }}>
                    Found Item
                </option>
            </select>

            @error('type')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="title">Item Name</label>

            <input
                type="text"
                name="title"
                id="title"
                value="{{ old('title', $item->title) }}"
                required
            >

            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="category_id">Category</label>

            <select name="category_id" id="category_id" required>
                <option value="">Select Category</option>

                @foreach($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>

            <textarea
                name="description"
                id="description"
                required
            >{{ old('description', $item->description) }}</textarea>

            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="location">Location</label>

            <input
                type="text"
                name="location"
                id="location"
                value="{{ old('location', $item->location) }}"
                required
            >

            @error('location')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="date_reported">Date Reported</label>

            <input
                type="date"
                name="date_reported"
                id="date_reported"
                value="{{ old('date_reported', $item->date_reported ? \Carbon\Carbon::parse($item->date_reported)->format('Y-m-d') : '') }}"
                required
            >

            @error('date_reported')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Current Image</label>

            @if($item->image)
                <img
                    src="{{ asset('storage/' . $item->image) }}"
                    alt="Current item image"
                    class="current-image"
                >
            @else
                <p>No image uploaded.</p>
            @endif
        </div>

        <div class="form-group">
            <label for="image">Upload New Image (Optional)</label>

            <input
                type="file"
                name="image"
                id="image"
                accept="image/*"
            >

            <span class="help-text">
                Leave this blank if you want to keep the current image.
            </span>

            @error('image')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="actions">
            <button type="submit" class="btn">
                Save Changes
            </button>

            <a
                href="{{ route('items.show', $item->id) }}"
                class="btn btn-secondary"
            >
                Cancel
            </a>
        </div>

    </form>

</div>

</body>
</html>
