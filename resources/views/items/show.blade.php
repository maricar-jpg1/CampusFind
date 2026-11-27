<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item Details | CampusFind</title>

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
            margin: 45px auto;
            padding: 35px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 5px 20px #0000000d;
        }

        h2 {
            color: #5d4a9c;
            margin-top: 0;
        }

        .item-title {
            margin-top: 20px;
            font-size: 27px;
        }

        .item-image {
            display: block;
            width: 100%;
            max-height: 350px;
            object-fit: contain;
            border-radius: 10px;
            margin: 20px 0;
            background: #f5f2ff;
        }

        .badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            background: #eee9ff;
            color: #6856aa;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge.lost {
            background: #ffe2e2;
            color: #c62828;
        }

        .badge.found {
            background: #dcfce7;
            color: #15803d;
        }

        .detail {
            margin: 17px 0;
            line-height: 1.6;
        }

        .label {
            font-weight: bold;
            color: #333;
        }

        .success-message {
            padding: 12px;
            margin: 15px 0;
            background: #dcfce7;
            color: #166534;
            border-radius: 8px;
        }

        .error-message {
            padding: 12px;
            margin: 15px 0;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 8px;
        }

        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 11px 20px;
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

        .btn-danger {
            background: #dc5151;
        }

        .btn-secondary {
            background: #777;
        }

        @media (max-width: 600px) {
            header {
                padding: 18px;
            }

            header h1 {
                font-size: 23px;
            }

            .container {
                margin: 20px;
                padding: 22px;
            }

            .item-title {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>CampusFind</h1>

    <a href="{{ route('items.index') }}" class="back-link">
        Back to Items
    </a>
</header>

<div class="container">

    <h2>Item Details</h2>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error-message">
            {{ session('error') }}
        </div>
    @endif

    @if($item->image)
        <img
            src="{{ asset('storage/' . $item->image) }}"
            alt="{{ $item->title }}"
            class="item-image"
        >
    @endif

    <h2 class="item-title">{{ $item->title }}</h2>

    <p class="badge {{ strtolower($item->type) }}">
        {{ $item->type }}
    </p>

    <div class="detail">
        <span class="label">Category:</span>
        {{ $item->category->name ?? 'Uncategorized' }}
    </div>

    <div class="detail">
        <span class="label">Description:</span>
        <p>{{ $item->description }}</p>
    </div>

    <div class="detail">
        <span class="label">Location:</span>
        {{ $item->location }}
    </div>

    <div class="detail">
        <span class="label">Date Reported:</span>
        {{ $item->date_reported
            ? \Carbon\Carbon::parse($item->date_reported)->format('F d, Y')
            : 'Not specified' }}
    </div>

    <div class="detail">
        <span class="label">Reported By:</span>
        {{ $item->user->name ?? 'Unknown User' }}
    </div>

    <div class="detail">
        <span class="label">Status:</span>
        {{ ucfirst($item->status) }}
    </div>

    @if(auth()->id() === $item->user_id || auth()->user()->role === 'admin')

        <div class="actions">

            <a href="{{ route('items.edit', $item->id) }}" class="btn">
                Edit Item
            </a>

            <form
                action="{{ route('items.destroy', $item->id) }}"
                method="POST"
                onsubmit="return confirm('Are you sure you want to delete this item?')"
            >
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger">
                    Delete Item
                </button>
            </form>

        </div>

    @endif

    <div class="actions">
        <a href="{{ route('items.index') }}" class="btn btn-secondary">
            Back to Items
        </a>
    </div>

</div>

</body>
</html>
