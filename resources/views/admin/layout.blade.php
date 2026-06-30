@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row gap-8">
        <!-- Sidebar -->
        <div class="w-full md:w-64 flex-shrink-0">
            <div class="bg-white rounded-lg shadow-md p-4 sticky top-4">
                <h3 class="font-bold text-lg mb-4 text-gray-800">Admin Panel</h3>
                <nav class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="block px-4 py-2 rounded hover:bg-gray-100 text-gray-700 {{ request()->routeIs('admin.dashboard') ? 'bg-katala-primary text-white hover:bg-katala-primary' : '' }}">
                        📊 Dashboard
                    </a>
                    <a href="{{ route('admin.orders.index') }}" 
                       class="block px-4 py-2 rounded hover:bg-gray-100 text-gray-700 {{ request()->routeIs('admin.orders.*') ? 'bg-katala-primary text-white hover:bg-katala-primary' : '' }}">
                        📦 Orders
                    </a>
                    <a href="{{ route('admin.products.index') }}" 
                       class="block px-4 py-2 rounded hover:bg-gray-100 text-gray-700 {{ request()->routeIs('admin.products.*') ? 'bg-katala-primary text-white hover:bg-katala-primary' : '' }}">
                        🛍️ Products
                    </a>
                </nav>
            </div>
        </div>

        <!-- Content -->
        <div class="flex-1 min-w-0">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @yield('admin-content')
        </div>
    </div>
</div>
@endsection