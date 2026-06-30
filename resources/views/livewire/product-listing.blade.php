<div>
    {{-- ── Search + filter bar ── --}}
    <div class="flex flex-wrap gap-3 mb-6">

        {{-- Search --}}
        <div class="flex-1 min-w-[200px] relative">
            <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-[15px] pointer-events-none"></i>
            <input
                type="text"
                wire:model.live="search"
                placeholder="Search products..."
                class="w-full pl-9 pr-4 py-2 text-[13px] border border-gray-200 rounded-lg
                       bg-white placeholder-gray-400 focus:outline-none focus:ring-2
                       focus:ring-[#c8622a]/30 focus:border-[#c8622a] transition"
            >
        </div>

        {{-- Category pills --}}
        <div class="flex flex-wrap gap-2">
            <button
                wire:click="clearFilter"
                class="px-4 py-1.5 rounded-full text-[12px] font-medium border transition-colors
                       {{ !$selectedCategory
                            ? 'bg-[#c8622a] text-white border-[#c8622a]'
                            : 'bg-white text-gray-500 border-gray-200 hover:bg-gray-50' }}"
            >
                All products
            </button>

            @foreach($categories as $category)
                <button
                    wire:click="filterByCategory({{ $category->id }})"
                    class="px-4 py-1.5 rounded-full text-[12px] font-medium border transition-colors
                           {{ $selectedCategory == $category->id
                                ? 'bg-[#c8622a] text-white border-[#c8622a]'
                                : 'bg-white text-gray-500 border-gray-200 hover:bg-gray-50' }}"
                >
                    {{ $category->icon }} {{ $category->name }}
                </button>
            @endforeach
        </div>

    </div>

    {{-- ── Product grid ── --}}
    @if($products->count() > 0)
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 md:gap-4">
            @foreach($products as $product)
                @php
                    $bgTints = ['bg-[#f5ede4]','bg-[#e4f0eb]','bg-[#f0ede0]','bg-[#e4ecf5]','bg-[#f5e4ec]','bg-[#e4f5ee]','bg-[#f0ebe4]','bg-[#e8e4f0]'];
                    $tint    = $bgTints[$loop->index % count($bgTints)];
                @endphp

                <div class="bg-white border border-gray-100 rounded-xl overflow-hidden
                            hover:shadow-md transition-shadow group">

                    {{-- Product image - Clickable to detail page --}}
                    <a href="{{ route('products.show', $product->slug) }}" class="block">
                        <div class="aspect-square {{ $tint }} flex items-center justify-center overflow-hidden">
                            @if($product->images && count($product->images) > 0)
                                <img src="{{ asset('storage/' . $product->images[0]) }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <span class="text-4xl">{{ $product->category->icon ?? '📦' }}</span>
                            @endif
                        </div>
                    </a>

                    {{-- Product info --}}
                    <div class="p-3">
                        <a href="{{ route('products.show', $product->slug) }}" class="block">
                            <p class="text-[11px] text-gray-400 mb-0.5">{{ $product->category->name }}</p>
                            <h3 class="text-[12px] font-medium text-gray-800 leading-snug hover:text-[#c8622a] transition-colors">
                                {{ $product->name }}
                            </h3>
                        </a>

                        {{-- Price row --}}
                        <div class="mt-1.5 flex items-center gap-1.5 flex-wrap">
                            <span class="text-[13px] font-semibold text-[#c8622a]">
                                ₦{{ number_format($product->price, 0) }}
                            </span>
                            @if($product->compare_price)
                                <span class="text-[11px] text-gray-400 line-through">
                                    ₦{{ number_format($product->compare_price, 0) }}
                                </span>
                                <span class="text-[10px] bg-red-50 text-red-500 px-1.5 py-0.5 rounded-full font-medium">
                                    -{{ $product->discount_percentage }}%
                                </span>
                            @endif
                        </div>

                        {{-- Actions --}}
                        <div class="mt-2.5 flex items-center justify-between gap-2">
                            <button wire:click="addToCart({{ $product->id }})" 
                                    class="bg-gradient-to-r from-[#c8622a] to-[#a84d1f] hover:from-[#a84d1f] hover:to-[#8a3d18] text-white text-xs font-medium px-3 py-1.5 rounded-lg transition-all duration-300 shadow-sm hover:shadow-md">
                                🛒 Add
                            </button>
                            <button class="text-gray-300 hover:text-[#c8622a] transition-colors" aria-label="Wishlist">
                                <i class="ti ti-heart text-[16px]"></i>
                            </button>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

    @else
        {{-- Empty state --}}
        <div class="text-center py-16">
            <span class="text-5xl">🔍</span>
            <p class="text-gray-500 text-[14px] mt-4">No products found</p>
            <button wire:click="clearFilter"
                    class="mt-3 text-[13px] text-[#c8622a] hover:underline">
                Clear filters
            </button>
        </div>
    @endif

</div>