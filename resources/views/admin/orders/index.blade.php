@extends('layouts.admin')

@section('title', 'Order Monitoring')

@section('content')
    <div class="admin-orders-page">

        <div class="admin-orders-heading">
            <div>
                <span class="admin-orders-eyebrow">MARKETPLACE</span>
                <h1>Order Monitoring</h1>
                <p>Pantau seluruh transaksi dan perkembangan pesanan DEWISH.</p>
            </div>
        </div>

        <div class="admin-orders-stats">
            <div class="admin-orders-stat">
                <span>Total Orders</span>
                <strong>{{ number_format($stats['total']) }}</strong>
            </div>

            <div class="admin-orders-stat">
                <span>Pending</span>
                <strong>{{ number_format($stats['pending']) }}</strong>
            </div>

            <div class="admin-orders-stat">
                <span>Processing</span>
                <strong>{{ number_format($stats['processing']) }}</strong>
            </div>

            <div class="admin-orders-stat">
                <span>Completed</span>
                <strong>{{ number_format($stats['completed']) }}</strong>
            </div>
        </div>

        <div class="admin-orders-panel">

            <div class="admin-orders-panel-heading">
                <div>
                    <h2>All Orders</h2>
                    <p>Daftar transaksi yang masuk ke marketplace.</p>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.orders.index') }}" class="admin-orders-filters">

                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nomor pesanan, pembeli, toko...">

                <select name="order_status">
                    <option value="">Semua Status Pesanan</option>
                    @foreach (['pending', 'processing', 'shipped', 'completed', 'cancelled'] as $status)
                        <option value="{{ $status }}" @selected(request('order_status') === $status)>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>

                <select name="payment_status">
                    <option value="">Semua Status Pembayaran</option>
                    @foreach (['pending', 'paid', 'failed', 'refunded'] as $status)
                        <option value="{{ $status }}" @selected(request('payment_status') === $status)>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>

                <button type="submit">Filter</button>

                <a href="{{ route('admin.orders.index') }}">Reset</a>
            </form>

            <div class="admin-orders-table-wrap">
                <table class="admin-orders-table">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Stores</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Order Status</th>
                            <th>Date</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>
                                    <strong>{{ $order->order_number }}</strong>
                                    <small>{{ $order->recipient_name }}</small>
                                </td>

                                <td>
                                    <strong>{{ $order->user?->name ?? '-' }}</strong>
                                    <small>{{ $order->user?->email ?? '-' }}</small>
                                </td>

                                <td>
                                    {{ $order->seller_orders_count }} toko
                                </td>

                                <td class="admin-orders-money">
                                    Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span
                                        class="admin-orders-status status-{{ \Illuminate\Support\Str::slug($order->payment_status) }}">
                                        {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                                    </span>
                                </td>

                                <td>
                                    <span
                                        class="admin-orders-status status-{{ \Illuminate\Support\Str::slug($order->order_status) }}">
                                        {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $order->created_at?->format('d M Y') }}
                                    <small>{{ $order->created_at?->format('H:i') }}</small>
                                </td>

                                <td>
                                    <a class="admin-orders-detail-link" href="{{ route('admin.orders.show', $order) }}">
                                        Details →
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="admin-orders-empty">
                                    Belum ada pesanan yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="admin-orders-pagination">
                {{ $orders->links() }}
            </div>

        </div>
    </div>
@endsection
