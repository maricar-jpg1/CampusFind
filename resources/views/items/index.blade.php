<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lost and Found Items | CampusFind</title>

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
        }

        .container {
            max-width: 1200px;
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

        h1 {
            color: #4c1d95;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-primary {
            background: #6d4aff;
            color: white;
        }

        .btn-back {
            background: #ede9fe;
            color: #5b21b6;
        }

        .btn-view {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .btn-edit {
            background: #fef3c7;
            color: #92400e;
        }

        .btn-delete {
            background: #fee2e2;
            color: #b91c1c;
        }

        .alert {
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 22px;
        }

        .item-card {
            border: 1px solid #eee;
            border-radius: 12px;
            overflow: hidden;
            background: white;
            transition: transform .2s;
        }

        .item-card:hover {
            transform: translateY(-3px);
        }

        .item-image {
            width: 100%;
            height: 190px;
            object-fit: cover;
            background: #ede9fe;
            display: block;
        }

        .no-image {
            height: 190px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ede9fe;
            color: #7c3aed;
            font-weight: bold;
        }

        .item-content {
            padding: 17px;
        }

        .item-title {
            color: #4c1d95;
            font-size: 18px;
            margin-bottom: 10px;
        }

        .item-description {
            color: #666;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 14px;
        }

        .item-info {
            font-size: 13px;
            color: #666;
            line-height: 1.9;
            margin-bottom: 13px;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            margin-right: 5px;
            margin-bottom: 10px;
        }

        .lost {
            background: #fee2e2;
            color: #b91c1c;
        }

        .found {
            background: #dcfce7;
            color: #166534;
        }

        .status {
            background: #ede9fe;
            color: #5b21b6;
        }

        .card-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 12px;
        }

        .card-actions form {
            display: inline;
        }

        .empty-state {
            text-align: center;
            padding: 45px 15px;
            color: #777;
        }

        .pagination {
            margin-top: 25px;
        }

        @media(max-width: 600px) {
            .container {
                padding: 12px;
                margin: 15px auto;
            }

            .panel {
                padding: 16px;
            }

            .header {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <div>
            <h1>Lost and Found Items</h1>
            <p class="subtitle">
                Browse reported lost and found items on CampusFind.
            </p>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('dashboard') }}" class="btn btn-back">
                Dashboard
            </a>

            <a href="{{ route('items.create') }}" class="btn btn-primary">
                + Report an Item
            </a>
        </div>
    </div>


    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif


    <!-- VALIDATION ERRORS -->
    @if($errors->any())
        <div class="alert error">
            <strong>Please check the following errors:</strong>

            <ul style="margin:10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <!-- ITEMS LIST -->
    <div class="panel">

        <h2 style="color:#4c1d95; margin-bottom:20px;">
            Available Reports
        </h2>

        @if($items->isEmpty())

            <div class="empty-state">
                <h3>No Items Found</h3>
                <p>There are currently no reported items.</p>

                <br>

                <a href="{{ route('items.create') }}"
                   class="btn btn-primary">
                    Report an Item
                </a>
            </div>

        @else

            <div class="items-grid">

                @foreach($items as $item)

                    <div class="item-card">

                        <!-- ITEM IMAGE -->
                        @if($item->image)
                            <img
                                src="{{ asset('storage/' . $item->image) }}"
                                alt="{{ $item->title }}"
                                class="item-image"
                            >
                        @else
                            <div class="no-image">
                                No Image Available
                            </div>
                        @endif


                        <div class="item-content">

                            <!-- ITEM TYPE -->
                            <span class="badge {{ $item->type === 'lost' ? 'lost' : 'found' }}">
                                {{ ucfirst($item->type) }}
                            </span>

                            <!-- ITEM STATUS -->
                            <span class="badge status">
                                {{ ucfirst($item->status) }}
                            </span>


                            <!-- TITLE -->
                            <h3 class="item-title">
                                {{ $item->title }}
                            </h3>


                            <!-- DESCRIPTION -->
                            <p class="item-description">
                                {{ \Illuminate\Support\Str::limit($item->description, 100) }}
                            </p>


                            <!-- ITEM DETAILS -->
                            <div class="item-info">

                                <div>
                                    <strong>Category:</strong>
                                    {{ $item->category?->name ?? 'Uncategorized' }}
                                </div>

                                <div>
                                    <strong>Location:</strong>
                                    {{ $item->location }}
                                </div>

                                <div>
                                    <strong>Date Reported:</strong>
                                    {{ $item->date_reported }}
                                </div>

                                <div>
                                    <strong>Reported By:</strong>
                                    {{ $item->user?->name ?? 'Unknown User' }}
                                </div>

                            </div>


                            <!-- ACTION BUTTONS -->
                            <div class="card-actions">

                                <a
                                    href="{{ route('items.show', $item) }}"
                                    class="btn btn-view"
                                >
                                    View Details
                                </a>


                                @if(auth()->id() === $item->user_id || auth()->user()->role === 'admin')

                                    <a
                                        href="{{ route('items.edit', $item) }}"
                                        class="btn btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('items.destroy', $item) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this item?')"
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

                                @endif

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>


            <!-- PAGINATION -->
            <div class="pagination">
                {{ $items->links() }}
            </div>

        @endif

    </div>

</div>

</body>
</html>
