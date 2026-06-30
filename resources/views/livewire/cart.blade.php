<div x-data="{ open: false }" class="relative">
    <button @click="open = !open" class="relative focus:outline-none flex items-center">
        <i class="ti ti-shopping-bag text-[20px] text-gray-700 hover:text-[#6d28d9] transition-colors"></i>

        @if($itemCount > 0)
            <span class="absolute -top-2 -right-2 bg-[#6d28d9] text-white text-[9px] w-4 h-4 rounded-full flex items-center justify-center font-medium">
                {{ $itemCount }}
            </span>
        @endif
    </button>

    <div x-show="open"
         @click.away="open = false"
         x-transition
         class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl shadow-purple-100 border border-purple-100 z-50 max-h-96 overflow-y-auto">

        @if(count($cart) > 0)
            <div class="p-4">
                <h3 class="font-semibold text-gray-800 mb-3 text-sm">Your Cart</h3>

                @foreach($cart as $id => $item)
                    <div class="flex items-center gap-3 py-2 border-b border-purple-50">
                        <div class="w-12 h-12 bg-purple-50 rounded-lg flex items-center justify-center shrink-0">
                            <span class="text-xl">{{ $item['image'] ? '🛍️' : '📦' }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-medium text-gray-800 truncate">{{ $item['name'] }}</p>
                            <p class="text-xs text-purple-500 mt-0.5 font-medium">₦{{ number_format($item['price'], 0) }}</p>
                        </div>
                        <div class="flex items-center gap-1 shrink-0 bg-purple-50 rounded-lg px-1">
                            <button wire:click="updateQuantity({{ $id }}, {{ $item['quantity'] - 1 }})"
                                    class="text-gray-400 hover:text-[#6d28d9] text-sm px-1 py-0.5 transition-colors">
                                −
                            </button>
                            <span class="text-xs font-semibold w-5 text-center text-gray-700">{{ $item['quantity'] }}</span>
                            <button wire:click="updateQuantity({{ $id }}, {{ $item['quantity'] + 1 }})"
                                    class="text-gray-400 hover:text-[#6d28d9] text-sm px-1 py-0.5 transition-colors">
                                +
                            </button>
                        </div>
                        <button wire:click="removeFromCart({{ $id }})"
                                class="text-gray-300 hover:text-red-400 ml-1 text-sm shrink-0 transition-colors">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                @endforeach

                <div class="mt-3 pt-3 border-t border-purple-100">
                    <div class="flex justify-between font-medium text-sm">
                        <span class="text-gray-500">Total:</span>
                        <span class="text-[#6d28d9] font-semibold">₦{{ number_format($total, 0) }}</span>
                    </div>
                    <a href="/checkout"
                       class="block mt-3 w-full bg-[#6d28d9] hover:bg-[#5b21b6] text-white text-center text-xs py-2.5 rounded-lg transition-colors font-medium">
                        Proceed to Checkout
                    </a>
                    <button wire:click="clearCart"
                            class="mt-2 text-[11px] text-gray-400 hover:text-red-400 text-center w-full block transition-colors">
                        Clear cart
                    </button>
                </div>
            </div>
        @else
            <div class="p-8 text-center">
                <div class="w-12 h-12 bg-purple-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="ti ti-shopping-bag text-purple-300 text-xl"></i>
                </div>
                <p class="text-gray-400 text-xs">Your cart is empty</p>
                <p class="text-purple-400 text-[11px] mt-1">Add something lovely ✨</p>
            </div>
        @endif
    </div>
</div>