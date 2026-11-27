<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report an Item | CampusFind</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f3ff;
            color: #333;
            padding-bottom: 40px;
        }

        header {
            background: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        header h1 {
            color: #6554a4;
        }

        header a {
            color: #6554a4;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            max-width: 650px;
            margin: 35px auto;
            padding: 30px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        h2 {
            color: #51428c;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #444;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        button {
            background: #7564bd;
            color: white;
            border: none;
            padding: 13px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #5b4b9a;
        }

        .cancel {
            display: inline-block;
            margin-left: 10px;
            color: #6554a4;
            text-decoration: none;
        }

        .error-box {
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<header>
    <h1>CampusFind</h1>
    <a href="{{ route('items.index') }}">Back to Items</a>
</header>

<div class="container">

    <h2>Report an Item</h2>
    <p class="subtitle">Provide the details of the lost or found item.</p>

    @if ($errors->any())
        <div class="error-box">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Item Title</label>
        <input
            type="text"
            name="title"
            value="{{ old('title') }}"
            placeholder="Example: Black Wallet"
            required
        >

        <label>Item Type</label>
        <select name="type" required>
            <option value="">Select item type</option>
            <option value="lost" {{ old('type') == 'lost' ? 'selected' : '' }}>Lost Item</option>
            <option value="found" {{ old('type') == 'found' ? 'selected' : '' }}>Found Item</option>
        </select>

        <label>Category</label>
        <select name="category_id" required>
            <option value="">Select category</option>

            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label>Description</label>
        <textarea
            name="description"
            placeholder="Describe the item, including its color, brand, or identifying features."
            required
        >{{ old('description') }}</textarea>

        <label>Location</label>
        <input
            type="text"
            name="location"
            value="{{ old('location') }}"
            placeholder="Where was the item lost or found?"
            required
        >

        <label>Date Reported</label>
        <input
            type="date"
            name="date_reported"
            value="{{ old('date_reported', date('Y-m-d')) }}"
            required
        >

        <label>Upload Item Image (Optional)</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit">Submit Report</button>

        <a href="{{ route('items.index') }}" class="cancel">Cancel</a>
    </form>

</div>

</body>
</html>
