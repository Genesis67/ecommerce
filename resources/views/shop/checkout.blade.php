@extends('layouts.app')

@section('title', 'Checkout — Katala Home')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">

    {{-- Page heading --}}
    <div class="mb-8">
        <p class="text-[12px] text-purple-400 font-medium tracking-widest uppercase mb-1">Almost there</p>
        <h1 class="text-[24px] font-semibold text-gray-900">Complete your order</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 items-start">

        {{-- ── LEFT: Checkout form (3/5) ── --}}
        <div class="lg:col-span-3">
            <form action="{{ route('checkout.process') }}" method="POST">
                @csrf

                {{-- Contact details section --}}
                <div class="bg-white border border-purple-100 rounded-2xl p-6 mb-4">
                    <div class="flex items-center gap-2 mb-5">
                        <div class="w-7 h-7 rounded-full bg-[#6d28d9] flex items-center justify-center shrink-0">
                            <i class="ti ti-user text-white text-[13px]"></i>
                        </div>
                        <h2 class="text-[14px] font-semibold text-gray-800">Contact details</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        {{-- Full Name --}}
                        <div class="sm:col-span-2">
                            <label for="name" class="block text-[12px] font-medium text-gray-600 mb-1.5">Full Name *</label>
                            <input type="text" name="name" id="name"
                                   value="{{ old('name', auth()->user()?->name) }}"
                                   placeholder="e.g. Amaka Johnson"
                                   class="w-full px-4 py-2.5 text-[13px] border border-gray-200 rounded-xl
                                          placeholder-gray-300 bg-gray-50 focus:bg-white
                                          focus:outline-none focus:ring-2 focus:ring-[#6d28d9]/20 focus:border-[#6d28d9]
                                          transition-all"
                                   required>
                            @error('name')
                                <p class="text-red-500 text-[11px] mt-1 flex items-center gap-1"><i class="ti ti-alert-circle text-[13px]"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="email" class="block text-[12px] font-medium text-gray-600 mb-1.5">Email Address *</label>
                            <input type="email" name="email" id="email"
                                   value="{{ old('email', auth()->user()?->email) }}"
                                   placeholder="you@example.com"
                                   class="w-full px-4 py-2.5 text-[13px] border border-gray-200 rounded-xl
                                          placeholder-gray-300 bg-gray-50 focus:bg-white
                                          focus:outline-none focus:ring-2 focus:ring-[#6d28d9]/20 focus:border-[#6d28d9]
                                          transition-all"
                                   required>
                            @error('email')
                                <p class="text-red-500 text-[11px] mt-1 flex items-center gap-1"><i class="ti ti-alert-circle text-[13px]"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Phone --}}
                        <div>
                            <label for="phone" class="block text-[12px] font-medium text-gray-600 mb-1.5">Phone Number *</label>
                            <input type="tel" name="phone" id="phone"
                                   value="{{ old('phone') }}"
                                   placeholder="08012345678"
                                   class="w-full px-4 py-2.5 text-[13px] border border-gray-200 rounded-xl
                                          placeholder-gray-300 bg-gray-50 focus:bg-white
                                          focus:outline-none focus:ring-2 focus:ring-[#6d28d9]/20 focus:border-[#6d28d9]
                                          transition-all"
                                   required>
                            @error('phone')
                                <p class="text-red-500 text-[11px] mt-1 flex items-center gap-1"><i class="ti ti-alert-circle text-[13px]"></i>{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Delivery address section --}}
                <div class="bg-white border border-purple-100 rounded-2xl p-6 mb-4">
                    <div class="flex items-center gap-2 mb-5">
                        <div class="w-7 h-7 rounded-full bg-[#6d28d9] flex items-center justify-center shrink-0">
                            <i class="ti ti-map-pin text-white text-[13px]"></i>
                        </div>
                        <h2 class="text-[14px] font-semibold text-gray-800">Delivery address</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        {{-- Street address --}}
                        <div class="sm:col-span-2">
                            <label for="address" class="block text-[12px] font-medium text-gray-600 mb-1.5">Street Address *</label>
                            <textarea name="address" id="address" rows="2"
                                      placeholder="House number, street name, estate..."
                                      class="w-full px-4 py-2.5 text-[13px] border border-gray-200 rounded-xl
                                             placeholder-gray-300 bg-gray-50 focus:bg-white resize-none
                                             focus:outline-none focus:ring-2 focus:ring-[#6d28d9]/20 focus:border-[#6d28d9]
                                             transition-all"
                                      required>{{ old('address') }}</textarea>
                            @error('address')
                                <p class="text-red-500 text-[11px] mt-1 flex items-center gap-1"><i class="ti ti-alert-circle text-[13px]"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- City --}}
                        <div>
                            <label for="city" class="block text-[12px] font-medium text-gray-600 mb-1.5">City *</label>
                            <input type="text" name="city" id="city"
                                   value="{{ old('city') }}"
                                   placeholder="Lagos"
                                   class="w-full px-4 py-2.5 text-[13px] border border-gray-200 rounded-xl
                                          placeholder-gray-300 bg-gray-50 focus:bg-white
                                          focus:outline-none focus:ring-2 focus:ring-[#6d28d9]/20 focus:border-[#6d28d9]
                                          transition-all"
                                   required>
                            @error('city')
                                <p class="text-red-500 text-[11px] mt-1 flex items-center gap-1"><i class="ti ti-alert-circle text-[13px]"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- State --}}
                        <div>
                            <label for="state" class="block text-[12px] font-medium text-gray-600 mb-1.5">State *</label>
                            <input type="text" name="state" id="state"
                                   value="{{ old('state') }}"
                                   placeholder="Lagos State"
                                   class="w-full px-4 py-2.5 text-[13px] border border-gray-200 rounded-xl
                                          placeholder-gray-300 bg-gray-50 focus:bg-white
                                          focus:outline-none focus:ring-2 focus:ring-[#6d28d9]/20 focus:border-[#6d28d9]
                                          transition-all"
                                   required>
                            @error('state')
                                <p class="text-red-500 text-[11px] mt-1 flex items-center gap-1"><i class="ti ti-alert-circle text-[13px]"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Order notes --}}
                        <div class="sm:col-span-2">
                            <label for="notes" class="block text-[12px] font-medium text-gray-600 mb-1.5">
                                Order Notes <span class="text-gray-400 font-normal">(optional)</span>
                            </label>
                            <textarea name="notes" id="notes" rows="2"
                                      placeholder="Any special delivery instructions..."
                                      class="w-full px-4 py-2.5 text-[13px] border border-gray-200 rounded-xl
                                             placeholder-gray-300 bg-gray-50 focus:bg-white resize-none
                                             focus:outline-none focus:ring-2 focus:ring-[#6d28d9]/20 focus:border-[#6d28d9]
                                             transition-all">{{ old('notes') }}</textarea>
                        </div>

                    </div>
                </div>

                {{-- Pay button --}}
                <button type="submit"
                        class="w-full bg-[#6d28d9] hover:bg-[#5b21b6] active:scale-[0.99] text-white
                               py-4 rounded-xl font-semibold text-[14px] tracking-wide
                               flex items-center justify-center gap-2.5
                               transition-all shadow-lg shadow-purple-200">
                    <i class="ti ti-lock text-[16px]"></i>
                    Pay with Paystack — ₦{{ number_format($total, 0) }}
                </button>

                <p class="text-center text-[11px] text-gray-400 mt-3 flex items-center justify-center gap-1">
                    <i class="ti ti-shield-check text-green-400 text-[13px]"></i>
                    Secured by Paystack · Your card details are never stored
                </p>

            </form>
        </div>

        {{-- ── RIGHT: Order summary (2/5) ── --}}
        <div class="lg:col-span-2">
            <div class="bg-white border border-purple-100 rounded-2xl p-5 sticky top-20">

                <h2 class="text-[14px] font-semibold text-gray-800 mb-4">Order Summary</h2>

                <div class="space-y-3 max-h-60 overflow-y-auto pr-1">
                    @foreach($items as $item)
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center shrink-0 text-lg">
                                📦
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[12px] font-medium text-gray-800 truncate">{{ $item['product']->name }}</p>
                                <p class="text-[11px] text-gray-400">× {{ $item['quantity'] }}</p>
                            </div>
                            <p class="text-[12px] font-semibold text-gray-700 shrink-0">
                                ₦{{ number_format($item['total'], 0) }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 pt-4 border-t border-purple-100 space-y-2.5">
                    <div class="flex justify-between text-[12px]">
                        <span class="text-gray-500">Subtotal</span>
                        <span class="text-gray-700">₦{{ number_format($subtotal, 0) }}</span>
                    </div>
                    <div class="flex justify-between text-[12px]">
                        <span class="text-gray-500">Shipping</span>
                        <span class="text-gray-700">₦{{ number_format($shipping, 0) }}</span>
                    </div>
                    <div class="flex justify-between text-[12px]">
                        <span class="text-gray-500">Tax</span>
                        <span class="text-gray-700">₦{{ number_format($tax, 0) }}</span>
                    </div>
                    <div class="flex justify-between text-[14px] font-bold pt-2 border-t border-purple-100">
                        <span class="text-gray-800">Total</span>
                        <span class="text-[#6d28d9]">₦{{ number_format($total, 0) }}</span>
                    </div>
                </div>

                {{-- Trust badges --}}
                <div class="mt-5 pt-4 border-t border-purple-50 grid grid-cols-3 gap-2 text-center">
                    <div class="flex flex-col items-center gap-1">
                        <i class="ti ti-truck text-[#6d28d9] text-[16px]"></i>
                        <p class="text-[10px] text-gray-400 leading-tight">Fast delivery</p>
                    </div>
                    <div class="flex flex-col items-center gap-1">
                        <i class="ti ti-shield-check text-[#6d28d9] text-[16px]"></i>
                        <p class="text-[10px] text-gray-400 leading-tight">Secure payment</p>
                    </div>
                    <div class="flex flex-col items-center gap-1">
                        <i class="ti ti-refresh text-[#6d28d9] text-[16px]"></i>
                        <p class="text-[10px] text-gray-400 leading-tight">Easy returns</p>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection