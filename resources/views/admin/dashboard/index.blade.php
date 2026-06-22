@extends('admin.layouts.app')

@section('content')

<h1>Admin Dashboard</h1>

<div class="row">

    <div class="card">
        <h3>Total Users</h3>
        <h2>{{ $users }}</h2>
    </div>

    <div class="card">
        <h3>Total Products</h3>
        <h2>{{ $products }}</h2>
    </div>

    <div class="card">
        <h3>Total Categories</h3>
        <h2>{{ $categories }}</h2>
    </div>

    <div class="card">
        <h3>Total Orders</h3>
        <h2>{{ $orders }}</h2>
    </div>

</div>

@endsection