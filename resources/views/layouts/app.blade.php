
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'StockMate')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #1e293b;
            padding: 25px 15px;
            display: flex;
            flex-direction: column;
        }

        .sidebar h3 {
            color: white;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a:hover {
            background-color: #334155;
            color: white;
        }

        .main-content {
            padding: 30px;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #475569;
            padding-top: 20px;
        }

        .user-info {
            color: white;
            padding: 10px 15px;
            font-size: 14px;
        }

        .logout-btn {
            width: 100%;
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            text-align: left;
        }

        .logout-btn:hover {
            background-color: #bb2d3b;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-2 sidebar">
            <h3>StockMate</h3>

            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('categories.index') }}">Categories</a>
            <a href="{{ route('suppliers.index') }}">Suppliers</a>
            <a href="{{ route('products.index') }}">Products</a>
            <a href="{{ route('stock-transactions.index') }}">Stock Transactions</a>

            <div class="sidebar-bottom">
                <div class="user-info">
                    <div class="fw-bold">{{ Auth::user()->name }}</div>
                    <small class="text-secondary">{{ Auth::user()->email }}</small>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-10 main-content">
            <div class="content-card">

                @yield('content')

            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
