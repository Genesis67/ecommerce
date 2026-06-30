@extends('admin.layout')

@section('admin-content')
<div>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Order #{{ $order->order_number }}</h1>
            <p class="text-gray-500 text-sm">Placed on {{ $order->created_at->format('F d, Y H:i') }}</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="text-gray-600 hover:text-gray-800">
            ← Back to Orders
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Order Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Status Update -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="font-bold text-gray-800 mb-4">Update Status</h2>
                <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="flex flex-wrap gap-4">
                    @csrf
                    @method('PUT')
                    <div class="flex-1 min-w-[200px]">
                        <select name="status" class="w-full rounded-lg border-gray-300">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-katala-primary text-green px-6 py-2 rounded-lg hover:bg-opacity-90">
                        Update Status
                    </button>
                </form>

                <div class="mt-4 flex gap-4 text-sm">
                    <div>
                        <span class="text-gray-500">Current Status:</span>
                        <span class="px-2 py-1 rounded-full text-xs {{ $order->status_badge_class }} ml-2">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    <div>
                        <span class="text-gray-500">Payment:</span>
                        <span class="px-2 py-1 rounded-full text-xs {{ $order->payment_status_badge_class }} ml-2">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="font-bold text-gray-800 mb-4">Order Items</h2>
                <div class="space-y-3">
                    @foreach($order->items as $item)
                        <div class="flex items-center justify-between border-b pb-3">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center">
                                    <span class="text-2xl">📦</span>
                                </div>
                                <div>
                                    <div class="font-medium">{{ $item->product->name }}</div>
                                    <div class="text-sm text-gray-500">Qty: {{ $item->quantity }}</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-semibold">₦{{ number_format($item->total_price, 0) }}</div>
                                <div class="text-xs text-gray-500">₦{{ number_format($item->unit_price, 0) }} each</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 pt-4 border-t">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Subtotal</span>
                        <span>₦{{ number_format($order->subtotal, 0) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Shipping</span>
                        <span>₦{{ number_format($order->shipping_cost, 0) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Tax</span>
                        <span>₦{{ number_format($order->tax, 0) }}</span>
                    </div>
                    @if($order->discount > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Discount</span>
                            <span class="text-green-600">-₦{{ number_format($order->discount, 0) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between font-bold text-lg mt-2 pt-2 border-t">
                        <span>Total</span>
                        <span class="text-katala-primary">₦{{ number_format($order->total_amount, 0) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Customer Info -->
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="font-bold text-gray-800 mb-4">Customer Information</h2>
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="text-gray-500">Name:</span>
                        <div class="font-medium">{{ $order->customer->name ?? 'Guest' }}</div>
                    </div>
                    <div>
                        <span class="text-gray-500">Email:</span>
                        <div class="font-medium">{{ $order->customer->email ?? 'N/A' }}</div>
                    </div>
                    <div>
                        <span class="text-gray-500">Phone:</span>
                        <div class="font-medium">{{ $order->customer->phone ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="font-bold text-gray-800 mb-4">Shipping Address</h2>
                <div class="text-sm">
                    @if($order->shipping_address)
                        <p>{{ $order->shipping_address['address'] ?? 'N/A' }}</p>
                        <p>{{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }}</p>
                        <p>{{ $order->shipping_address['country'] ?? 'Nigeria' }}</p>
                        @if(isset($order->shipping_address['postal_code']))
                            <p>{{ $order->shipping_address['postal_code'] }}</p>
                        @endif
                    @else
                        <p class="text-gray-500">No address provided</p>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="font-bold text-gray-800 mb-4">Payment Details</h2>
                <div class="space-y-2 text-sm">
                    <div>
                        <span class="text-gray-500">Method:</span>
                        <div class="font-medium">{{ $order->payment_method ?? 'Not set' }}</div>
                    </div>
                    <div>
                        <span class="text-gray-500">Reference:</span>
                        <div class="font-medium text-xs break-all">{{ $order->transaction_ref ?? 'N/A' }}</div>
                    </div>
                    @if($order->paid_at)
                        <div>
                            <span class="text-gray-500">Paid at:</span>
                            <div class="font-medium">{{ $order->paid_at->format('F d, Y H:i') }}</div>
                        </div>
                    @endif
                </div>
            </div>

            @if($order->customer_notes)
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="font-bold text-gray-800 mb-4">Customer Notes</h2>
                    <p class="text-sm text-gray-600">{{ $order->customer_notes }}</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection