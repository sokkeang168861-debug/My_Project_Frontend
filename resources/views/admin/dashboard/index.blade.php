@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')
@section('page_kicker', 'Store overview')
@section('page_title', 'Dashboard')

@push('styles')
<style>
    .dashboard-grid {
        display: grid;
        gap: 18px;
    }

    .metric-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .metric-card {
        position: relative;
        min-height: 150px;
        padding: 20px;
        overflow: hidden;
        background: #ffffff;
        border: 1px solid var(--admin-line);
        border-radius: 8px;
        box-shadow: 0 16px 36px rgba(17, 24, 39, .06);
    }

    .metric-card::after {
        content: "";
        position: absolute;
        right: -28px;
        bottom: -32px;
        width: 112px;
        height: 112px;
        border-radius: 50%;
        background: rgba(29, 78, 216, .08);
    }

    .metric-card:nth-child(2)::after {
        background: rgba(15, 118, 110, .1);
    }

    .metric-card:nth-child(3)::after {
        background: rgba(180, 83, 9, .1);
    }

    .metric-card:nth-child(4)::after {
        background: rgba(185, 28, 28, .08);
    }

    .metric-label {
        margin: 0;
        color: var(--admin-muted);
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .06em;
    }

    .metric-value {
        margin: 12px 0 8px;
        color: var(--admin-ink);
        font-size: 34px;
        line-height: 1;
        font-weight: 850;
        letter-spacing: 0;
    }

    .metric-note {
        margin: 0;
        color: var(--admin-muted);
        font-size: 14px;
        font-weight: 650;
    }

    .dashboard-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.45fr) minmax(320px, .75fr);
        gap: 18px;
    }

    .dashboard-panel {
        padding: 20px;
        background: #ffffff;
        border: 1px solid var(--admin-line);
        border-radius: 8px;
        box-shadow: 0 16px 36px rgba(17, 24, 39, .06);
    }

    .panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 16px;
    }

    .panel-title {
        margin: 0;
        font-size: 18px;
        font-weight: 800;
    }

    .panel-link {
        color: var(--admin-primary);
        font-size: 14px;
        font-weight: 750;
        text-decoration: none;
    }

    .panel-link:hover {
        color: var(--admin-primary-dark);
    }

    .status-stack {
        display: grid;
        gap: 14px;
    }

    .status-row {
        display: grid;
        grid-template-columns: 120px minmax(0, 1fr) 44px;
        align-items: center;
        gap: 12px;
        color: var(--admin-muted);
        font-size: 14px;
        font-weight: 700;
    }

    .status-track {
        height: 10px;
        overflow: hidden;
        background: #edf2f7;
        border-radius: 999px;
    }

    .status-fill {
        height: 100%;
        min-width: 4px;
        background: var(--admin-primary);
        border-radius: inherit;
    }

    .status-fill.pending {
        background: var(--admin-warn);
    }

    .status-fill.completed {
        background: var(--admin-accent);
    }

    .quick-actions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .quick-action {
        min-height: 88px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px;
        color: var(--admin-ink);
        background: #f8fafc;
        border: 1px solid var(--admin-line);
        border-radius: 8px;
        text-decoration: none;
        font-weight: 800;
    }

    .quick-action:hover {
        color: #ffffff;
        background: var(--admin-primary);
        border-color: var(--admin-primary);
    }

    .quick-action span {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        color: #ffffff;
        background: var(--admin-primary);
        font-size: 13px;
    }

    .quick-action:hover span {
        color: var(--admin-primary);
        background: #ffffff;
    }

    .empty-state {
        min-height: 160px;
        display: grid;
        place-items: center;
        padding: 24px;
        color: var(--admin-muted);
        background: #f8fafc;
        border: 1px dashed var(--admin-line);
        border-radius: 8px;
        text-align: center;
        font-weight: 700;
    }

    .stock-alert {
        color: var(--admin-danger);
        font-weight: 800;
    }

    @media (max-width: 1100px) {
        .metric-grid,
        .dashboard-layout {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 720px) {
        .metric-grid,
        .dashboard-layout,
        .quick-actions {
            grid-template-columns: 1fr;
        }

        .status-row {
            grid-template-columns: 95px minmax(0, 1fr) 36px;
        }

        .metric-value {
            font-size: 30px;
        }
    }
</style>
@endpush

@section('content')
@php
    $orderTotal = max($orders, 1);
    $knownStatuses = ['pending', 'completed', 'cancelled'];
@endphp

<div class="dashboard-grid">
    <section class="metric-grid">
        <div class="metric-card">
            <p class="metric-label">Revenue</p>
            <h3 class="metric-value">${{ number_format($totalRevenue, 2) }}</h3>
            <p class="metric-note">{{ $completedOrders }} completed orders</p>
        </div>

        <div class="metric-card">
            <p class="metric-label">Orders</p>
            <h3 class="metric-value">{{ number_format($orders) }}</h3>
            <p class="metric-note">{{ $pendingOrders }} waiting to process</p>
        </div>

        <div class="metric-card">
            <p class="metric-label">Products</p>
            <h3 class="metric-value">{{ number_format($products) }}</h3>
            <p class="metric-note">
                <span class="{{ $lowStockProducts > 0 ? 'stock-alert' : '' }}">
                    {{ $lowStockProducts }} low stock
                </span>
            </p>
        </div>

        <div class="metric-card">
            <p class="metric-label">Customers</p>
            <h3 class="metric-value">{{ number_format($users) }}</h3>
            <p class="metric-note">{{ number_format($categories) }} product categories</p>
        </div>
    </section>

    <section class="dashboard-layout">
        <div class="dashboard-panel">
            <div class="panel-heading">
                <h3 class="panel-title">Recent Orders</h3>
                <a class="panel-link" href="{{ route('admin.orders.index') }}">View all</a>
            </div>

            @if($recentOrders->isEmpty())
                <div class="empty-state">No orders yet.</div>
            @else
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Customer</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                            <tr>
                                <td>
                                    <a class="panel-link" href="{{ route('admin.orders.show', $order) }}">
                                        #{{ $order->id }}
                                    </a>
                                </td>
                                <td>{{ $order->user->name ?? 'Guest customer' }}</td>
                                <td>
                                    <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'warning' : 'secondary') }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>${{ number_format($order->total_price, 2) }}</td>
                                <td>{{ $order->created_at->format('M d, Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="dashboard-panel">
            <div class="panel-heading">
                <h3 class="panel-title">Order Status</h3>
            </div>

            <div class="status-stack">
                @foreach($knownStatuses as $status)
                    @php
                        $count = (int) ($orderStatusCounts[$status] ?? 0);
                        $percent = ($count / $orderTotal) * 100;
                    @endphp
                    <div class="status-row">
                        <span>{{ ucfirst($status) }}</span>
                        <div class="status-track">
                            <div class="status-fill {{ $status }}" style="width: {{ $percent }}%;"></div>
                        </div>
                        <span>{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="dashboard-layout">
        <div class="dashboard-panel">
            <div class="panel-heading">
                <h3 class="panel-title">Top Products</h3>
                <a class="panel-link" href="{{ route('products.index') }}">Manage products</a>
            </div>

            @if($topProducts->isEmpty())
                <div class="empty-state">No products yet.</div>
            @else
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Stock</th>
                                <th>Sold</th>
                                <th>Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topProducts as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td class="{{ $product->stock <= 5 ? 'stock-alert' : '' }}">
                                    {{ $product->stock }}
                                </td>
                                <td>{{ (int) ($product->sold_count ?? 0) }}</td>
                                <td>${{ number_format($product->price, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="dashboard-panel">
            <div class="panel-heading">
                <h3 class="panel-title">Quick Actions</h3>
            </div>

            <div class="quick-actions">
                <a class="quick-action" href="{{ route('products.create') }}">
                    Add product
                    <span>P</span>
                </a>
                <a class="quick-action" href="{{ route('categories.create') }}">
                    Add category
                    <span>C</span>
                </a>
                <a class="quick-action" href="{{ route('admin.orders.index') }}">
                    Review orders
                    <span>O</span>
                </a>
                <a class="quick-action" href="{{ route('admin.users.index') }}">
                    View users
                    <span>U</span>
                </a>
            </div>
        </div>
    </section>
</div>
@endsection
