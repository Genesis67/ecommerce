@extends('admin.layout')

@section('admin-content')
<div>
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Dashboard</h1>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Orders</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['total_orders'] ?? 0 }}</p>
                </div>
                <div class="text-3xl">📦</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Pending Orders</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $stats['pending_orders'] ?? 0 }}</p>
                </div>
                <div class="text-3xl">⏳</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Paid Orders</p>
                    <p class="text-2xl font-bold text-green-600">{{ $stats['paid_orders'] ?? 0 }}</p>
                </div>
                <div class="text-3xl">✅</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Revenue</p>
                    <p class="text-2xl font-bold text-katala-primary">₦{{ number_format($stats['total_revenue'] ?? 0, 0) }}</p>
                </div>
                <div class="text-3xl">💰</div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Recent Orders</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-katala-primary hover:underline text-sm">
                View All →
            </a>
        </div>

        @if(isset($recentOrders) && $recentOrders->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-gray-500 text-sm border-b">
                            <th class="pb-2">Order #</th>
                            <th class="pb-2">Customer</th>
                            <th class="pb-2">Total</th>
                            <th class="pb-2">Status</th>
                            <th class="pb-2">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-2">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-katala-primary hover:underline">
                                        {{ $order->order_number }}
                                    </a>
                                </td>
                                <td class="py-2">{{ $order->customer->name ?? 'N/A' }}</td>
                                <td class="py-2">₦{{ number_format($order->total_amount, 0) }}</td>
                                <td class="py-2">
                                    <span class="px-2 py-1 rounded-full text-xs {{ $order->status_badge_class }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="py-2 text-sm">{{ $order->created_at->format('M d, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 text-center py-8">No orders yet.</p>
        @endif
    </div>
</div>
@endsection