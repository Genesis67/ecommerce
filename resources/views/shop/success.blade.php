@extends('layouts.app')

@section('title', 'Payment Successful - Katala Home')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-12">
    <div class="bg-white rounded-lg shadow-md p-8 text-center">
        <div class="text-6xl mb-4">✅</div>
        <h1 class="text-2xl font-bold mb-2">Payment Successful!</h1>
        <p class="text-gray-600 mb-6">Thank you for your order. We'll send you a confirmation email shortly.</p>

        <div class="bg-gray-50 rounded-lg p-4 text-left mb-6">
            <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
            <p><strong>Total:</strong> ₦{{ number_format($order->total_amount, 2) }}</p>
            <p><strong>Status:</strong> 
                @if($processing)
                    <span class="text-yellow-600">Processing payment...</span>
                @else
                    <span class="text-green-600">Paid</span>
                @endif
            </p>
        </div>

        <div class="space-y-3">
            <a href="{{ route('home') }}" class="inline-block bg-katala-primary text-white px-6 py-3 rounded-lg hover:bg-opacity-90">
                Continue Shopping
            </a>
            @if(!$processing)
                <a href="#" class="block text-katala-primary hover:underline">
                    View Order Details
                </a>
            @endif
        </div>

        @if($processing)
            <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <p class="text-yellow-700 text-sm">
                    ⏳ We're verifying your payment. You'll receive a confirmation email once complete.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection