@extends('layouts.app')

@section('title', 'All Products - Katala Home')

@section('content')
    <div class="max-w-7xl mx-auto px-5 md:px-8 py-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-[16px] font-medium text-gray-900">All Products</h2>
        </div>
        @livewire('product-listing')
    </div>
@endsection