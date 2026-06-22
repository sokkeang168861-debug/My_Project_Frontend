<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>

    <style>
        body{
            font-family: Arial;
            margin:0;
        }

        .sidebar{
            width:250px;
            height:100vh;
            background:#333;
            color:white;
            position:fixed;
        }

        .sidebar a{
            display:block;
            color:white;
            padding:15px;
            text-decoration:none;
        }

        .content{
            margin-left:250px;
            padding:20px;
        }

        .card{
            border:1px solid #ddd;
            padding:20px;
            margin:10px;
            display:inline-block;
            width:200px;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>E-Commerce Admin</h2>

    <a href="{{ route('admin.dashboard') }}">Dashboard</a>

    <a href="{{ route('categories.index') }}">Categories</a>

    <a href="{{ route('products.index') }}">Products</a>

    <a href="{{ route('admin.users.index') }}">Users</a>

    <a href="{{ route('admin.orders.index') }}">Orders</a>
</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>