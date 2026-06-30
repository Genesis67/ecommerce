<div>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="text-sm mb-6">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-[#c8622a]">Home</a>
            <span class="text-gray-400 mx-2">/</span>
            <a href="{{ route('home') }}#products" class="text-gray-500 hover:text-[#c8622a]">Products</a>
            <span class="text-gray-400 mx-2">/</span>
            <span class="text-gray-800">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- LEFT: Product Images -->
            <div>
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <!-- Main Image -->
                    <div class="relative aspect-square bg-gray-100 flex items-center justify-center">
                        @if($product->images && count($product->images) > 0)
                            <img src="{{ asset('storage/' . $product->images[0]) }}" 
                                 alt="{{ $product->name }}"
                                 id="mainImage"
                                 class="w-full h-full object-contain">
                        @else
                            <span class="text-6xl">{{ $product->category->icon ?? '📦' }}</span>
                        @endif
                    </div>

                    <!-- Thumbnail Gallery -->
                    @if($product->images && count($product->images) > 1)
                        <div class="flex gap-2 p-4 border-t overflow-x-auto">
                            @foreach($product->images as $index => $image)
                                <button onclick="changeImage('{{ asset('storage/' . $image) }}', this)" 
                                        class="thumbnail-btn w-20 h-20 flex-shrink-0 border-2 rounded-lg hover:border-[#c8622a] transition-colors {{ $loop->first ? 'border-[#c8622a]' : 'border-gray-200' }}">
                                    <img src="{{ asset('storage/' . $image) }}" 
                                         alt="Product image {{ $index + 1 }}"
                                         class="w-full h-full object-cover rounded-lg">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- RIGHT: Product Details -->
            <div>
                <div class="bg-white rounded-xl shadow-md p-6">
                    <!-- Category -->
                    <p class="text-sm text-gray-500 mb-2">
                        {{ $product->category->icon }} {{ $product->category->name }}
                    </p>

                    <!-- Name -->
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">
                        {{ $product->name }}
                    </h1>

                    <!-- Price -->
                    <div class="flex items-center gap-3 mb-4">
                        <span class="text-3xl font-bold text-[#c8622a]">
                            ₦{{ number_format($product->price, 0) }}
                        </span>
                        @if($product->compare_price)
                            <span class="text-xl text-gray-400 line-through">
                                ₦{{ number_format($product->compare_price, 0) }}
                            </span>
                            <span class="bg-red-100 text-red-600 px-2 py-1 rounded-full text-sm font-semibold">
                                -{{ $product->discount_percentage }}%
                            </span>
                        @endif
                    </div>

                    <!-- Stock Status -->
                    <div class="mb-4">
                        @if($product->stock_quantity > 0)
                            <span class="text-green-600 text-sm font-medium">
                                ✅ In Stock ({{ $product->stock_quantity }} available)
                            </span>
                        @else
                            <span class="text-red-600 text-sm font-medium">
                                ❌ Out of Stock
                            </span>
                        @endif
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-700 mb-2">Description</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            {{ $product->description }}
                        </p>
                    </div>

                    <!-- Quantity Selector -->
                    <div class="flex items-center gap-4 mb-6">
                        <span class="text-gray-700 font-medium">Quantity:</span>
                        <div class="flex items-center border rounded-lg overflow-hidden">
                            <button wire:click="decrementQuantity" 
                                    class="px-3 py-2 bg-gray-100 hover:bg-gray-200 transition-colors text-gray-700 font-bold">
                                −
                            </button>
                            <input type="number" 
                                   wire:model="quantity"
                                   min="1" 
                                   max="{{ $product->stock_quantity }}"
                                   class="w-16 text-center border-0 focus:ring-0">
                            <button wire:click="incrementQuantity" 
                                    class="px-3 py-2 bg-gray-100 hover:bg-gray-200 transition-colors text-gray-700 font-bold">
                                +
                            </button>
                        </div>
                    </div>

                    <!-- Add to Cart Button -->
                    @if($product->stock_quantity > 0)
                        <button wire:click="addToCart" 
                                class="w-full bg-gradient-to-r from-[#c8622a] to-[#a84d1f] hover:from-[#a84d1f] hover:to-[#8a3d18] text-white py-3 rounded-lg font-semibold transition-all duration-300 flex items-center justify-center gap-2 shadow-md hover:shadow-lg">
                            <span class="text-xl">🛒</span> Add to Cart
                        </button>
                    @else
                        <button disabled 
                                class="w-full bg-gray-300 text-gray-500 py-3 rounded-lg font-semibold cursor-not-allowed">
                            Out of Stock
                        </button>
                    @endif

                    <!-- Success Message -->
                    @if(session()->has('message'))
                        <div class="mt-4 p-3 bg-green-100 text-green-700 rounded-lg text-sm">
                            {{ session('message') }}
                        </div>
                    @endif

                    <!-- Related Products (Mobile) -->
                    @if($relatedProducts->count() > 0)
                        <div class="lg:hidden mt-6 pt-6 border-t">
                            <h3 class="font-semibold text-gray-700 mb-3">You Might Also Like</h3>
                            <div class="grid grid-cols-2 gap-4">
                                @foreach($relatedProducts as $related)
                                    <a href="{{ route('products.show', $related->slug) }}" class="group">
                                        <div class="bg-gray-100 rounded-lg aspect-square flex items-center justify-center overflow-hidden">
                                            @if($related->images && count($related->images) > 0)
                                                <img src="{{ asset('storage/' . $related->images[0]) }}" 
                                                     alt="{{ $related->name }}"
                                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                            @else
                                                <span class="text-3xl">{{ $related->category->icon ?? '📦' }}</span>
                                            @endif
                                        </div>
                                        <p class="text-sm font-medium mt-2 group-hover:text-[#c8622a] transition-colors">{{ $related->name }}</p>
                                        <p class="text-sm font-bold text-[#c8622a]">₦{{ number_format($related->price, 0) }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Related Products (Desktop) -->
        @if($relatedProducts->count() > 0)
            <div class="hidden lg:block mt-12">
                <h3 class="text-xl font-bold text-gray-800 mb-6">You Might Also Like</h3>
                <div class="grid grid-cols-4 gap-6">
                    @foreach($relatedProducts as $related)
                        <a href="{{ route('products.show', $related->slug) }}" class="group">
                            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                                <div class="aspect-square bg-gray-100 flex items-center justify-center overflow-hidden">
                                    @if($related->images && count($related->images) > 0)
                                        <img src="{{ asset('storage/' . $related->images[0]) }}" 
                                             alt="{{ $related->name }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                    @else
                                        <span class="text-4xl">{{ $related->category->icon ?? '📦' }}</span>
                                    @endif
                                </div>
                                <div class="p-4">
                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#c8622a] transition-colors">
                                        {{ $related->name }}
                                    </p>
                                    <p class="text-sm font-bold text-[#c8622a] mt-1">
                                        ₦{{ number_format($related->price, 0) }}
                                    </p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <script>
        function changeImage(src, button) {
            document.getElementById('mainImage').src = src;
            
            document.querySelectorAll('.thumbnail-btn').forEach(btn => {
                btn.classList.remove('border-[#c8622a]');
                btn.classList.add('border-gray-200');
            });
            button.classList.remove('border-gray-200');
            button.classList.add('border-[#c8622a]');
        }
    </script>
</div>