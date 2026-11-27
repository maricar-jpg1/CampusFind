<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Items | CampusFind</title>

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

        .header-links a {
            color: #6554a4;
            text-decoration: none;
            margin-left: 18px;
            font-weight: bold;
        }

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .top-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .top-section h2 {
            color: #51428c;
            margin-bottom: 8px;
        }

        .add-button {
            background: #7564bd;
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 8px;
        }

        .add-button:hover {
            background: #5b4b9a;
        }

        .items-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }

        .item-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .item-card h3 {
            color: #51428c;
            margin-bottom: 12px;
        }

        .item-card p {
            margin-bottom: 10px;
            color: #666;
            line-height: 1.5;
        }

        .type {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .lost {
            background: #fee2e2;
            color: #b91c1c;
        }

        .found {
            background: #dcfce7;
            color: #15803d;
        }

        .status {
            color: #6554a4;
            font-weight: bold;
        }

        .view-button {
            display: inline-block;
            margin-top: 10px;
            background: #7564bd;
            color: white;
            padding: 9px 15px;
            border-radius: 7px;
            text-decoration: none;
        }

        .empty {
            background: white;
            padding: 40px;
            text-align: center;
            border-radius: 12px;
            color: #777;
        }

        @media (max-width: 600px) {
            .top-section {
                flex-direction: column;
                align-items: flex-start;
            }

            header {
                padding: 18px 20px;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>CampusFind</h1>

    <div class="header-links">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('claims.index') }}">My Claims</a>
    </div>
</header>

<div class="container">

    <div class="top-section">
        <div>
            <h2>Lost and Found Items</h2>
            <p>Browse items reported around your campus.</p>
        </div>

        <a href="{{ route('items.create') }}" class="add-button">
            + Report an Item
        </a>
    </div>

    @if(isset($items) && $items->count() > 0)

        <div class="items-container">

            @foreach($items as $item)

                <div class="item-card">

                    <span class="type {{ $item->type === 'lost' ? 'lost' : 'found' }}">
                        {{ strtoupper($item->type) }}
                    </span>

                    <h3>{{ $item->title }}</h3>

                    <p>{{ $item->description }}</p>

                    <p>
                        <strong>Location:</strong>
                        {{ $item->location }}
                    </p>

                    <p>
                        <strong>Date Reported:</strong>
                        {{ $item->date_reported }}
                    </p>

                    <p>
                        <strong>Status:</strong>
                        <span class="status">{{ ucfirst($item->status) }}</span>
                    </p>

                    <a href="{{ route('items.show', $item->id) }}" class="view-button">
                        View Details
                    </a>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty">
            <h3>No Items Found</h3>
            <p>There are currently no lost or found items reported.</p>
            <p>You can report an item using the button above.</p>
        </div>

    @endif

</div>

</body>
</html>
