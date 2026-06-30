@extends('layouts.app')

@section('title', 'Katala Home - Quality Home Essentials')

@section('content')

    {{-- Hero --}}
    <section class="bg-[#f3f0ff] px-5 md:px-8 pt-10 pb-10">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10 items-center">

            {{-- Left: copy --}}
            <div>
            
                <p class="text-[11px] tracking-[0.18em] uppercase text-[#6d28d9] font-medium mb-3">
                    New arrivals — 2025 collection
                </p>
                <h1 class="text-[32px] md:text-[40px] font-medium leading-[1.2] text-gray-900">
                    Your home,<br>
                    <em class="not-italic text-[#6d28d9]">beautifully</em><br>
                    furnished.
                </h1>
                <p class="text-[14px] text-gray-500 leading-relaxed mt-4 max-w-sm">
                    Quality beddings, bathroom essentials, kitchenware and more —
                    delivered to your door anywhere in Nigeria.
                </p>
                <div class="flex gap-3 mt-6">
                    <a href="#products"
                       class="bg-[#6d28d9] hover:bg-[#5b21b6] text-white text-[13px] font-medium px-5 py-2.5 rounded-md transition-colors">
                        Shop now
                    </a>
                    <a href="#products"
                       class="border border-purple-200 hover:bg-[#1e1b4b] hover:text-white hover:border-[#1e1b4b] text-gray-700 text-[13px] font-medium px-5 py-2.5 rounded-md transition-colors">
                        View catalogue
                    </a>
                </div>
            </div>

            {{-- Right: category mosaic --}}
            <div class="grid grid-cols-2 gap-2">
                <div class="rounded-xl overflow-hidden aspect-square bg-[#ede9fe] flex flex-col items-center justify-center text-3xl">
                    🛏️
                    <span class="text-[10px] text-purple-400 mt-1.5 font-medium">Beddings</span>
                </div>
                <div class="rounded-xl overflow-hidden aspect-square bg-[#ddd6fe] flex flex-col items-center justify-center text-3xl">
                    🚿
                    <span class="text-[10px] text-purple-400 mt-1.5 font-medium">Bathroom</span>
                </div>
                <div class="rounded-xl overflow-hidden aspect-square bg-[#e8e4fe] flex flex-col items-center justify-center text-3xl">
                    🍳
                    <span class="text-[10px] text-purple-400 mt-1.5 font-medium">Kitchenware</span>
                </div>
                <div class="rounded-xl overflow-hidden aspect-square bg-[#c4b5fd] flex flex-col items-center justify-center text-3xl">
                    🏠
                    <span class="text-[10px] text-purple-600 mt-1.5 font-medium">Home Essentials</span>
                </div>
            </div>

        </div>
    </section>

    {{-- Products section --}}
    <div id="products" class="max-w-7xl mx-auto px-5 md:px-8 py-8">

        <div class="flex items-center justify-between mb-4">
            <h2 class="text-[16px] font-medium text-gray-900">Featured products</h2>
            <a href="{{ route('products.index') }}" class="text-[12px] text-[#6d28d9] hover:underline">See all →</a>
        </div>

        @livewire('product-listing')

    </div>

@endsection