<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | CampusFind</title>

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

        .logout button {
            background: #7564bd;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 7px;
            cursor: pointer;
        }

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h2 {
            color: #51428c;
            margin-bottom: 8px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .card h3 {
            color: #777;
            font-size: 15px;
            margin-bottom: 12px;
        }

        .card p {
            font-size: 28px;
            font-weight: bold;
            color: #6554a4;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .section h3 {
            color: #51428c;
            margin-bottom: 15px;
        }

        .actions a {
            display: inline-block;
            background: #7564bd;
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 7px;
            margin: 5px 8px 5px 0;
        }

        .actions a:hover {
            background: #5b4b9a;
        }
    </style>
</head>

<body>

<header>
    <h1>CampusFind</h1>

    <form class="logout" action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</header>

<div class="container">

    <div class="welcome">
        <h2>Welcome, {{ auth()->user()->name }}!</h2>
        <p>Manage lost and found items around your campus.</p>
    </div>

    <div class="cards">
        <div class="card">
            <h3>Total Items</h3>
            <p>{{ $totalItems ?? 0 }}</p>
        </div>

        <div class="card">
            <h3>Lost Items</h3>
            <p>{{ $lostItems ?? 0 }}</p>
        </div>

        <div class="card">
            <h3>Found Items</h3>
            <p>{{ $foundItems ?? 0 }}</p>
        </div>

        <div class="card">
            <h3>My Claims</h3>
            <p>{{ $myClaims ?? 0 }}</p>
        </div>
    </div>

    <div class="section">
        <h3>Quick Actions</h3>

        <div class="actions">
            <a href="{{ route('items.index') }}">View Items</a>
            <a href="{{ route('items.create') }}">Report an Item</a>
            <a href="{{ route('claims.index') }}">My Claims</a>
            <a href="{{ route('categories.index') }}">Categories</a>
        </div>
    </div>

</div>

</body>
</html>
