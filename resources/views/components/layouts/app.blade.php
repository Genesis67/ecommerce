<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Katala Home'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>
<body class="bg-[#f8f7ff] font-sans antialiased">

    {{-- Announcement bar --}}
    <div class="bg-[#1e1b4b] text-white px-5 py-2 flex items-center justify-between text-[11px]">
        <span class="opacity-70">🚚 Free delivery on orders over ₦15,000 — nationwide</span>
        <span class="bg-[#7c3aed] text-white text-[10px] px-3 py-0.5 rounded-full font-medium tracking-wide">NEW ARRIVALS</span>
    </div>

    {{-- Header --}}
    <header class="bg-white border-b border-purple-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-5 h-14 flex items-center justify-between gap-6">
            <a href="{{ url('/') }}" class="shrink-0 flex items-center">
                <img src="{{ asset('images/katala-logo.jpg') }}" alt="Katala Home" class="h-9 w-auto">
            </a>

            <nav class="hidden md:flex items-center gap-6 text-[13px] text-gray-500">
              <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-900 transition-colors">Admin</a>
                <a href="#" class="hover:text-gray-900 transition-colors">Beddings</a>
                <a href="#" class="hover:text-gray-900 transition-colors">Bathroom</a>
                <a href="#" class="hover:text-gray-900 transition-colors">Kitchenware</a>
                <a href="#" class="hover:text-gray-900 transition-colors">Home Essentials</a>
                <a href="#" class="text-[#6d28d9] font-medium hover:opacity-80 transition-opacity">Sale</a>
            </nav>

            <div class="flex items-center gap-4 text-gray-500">
                <button class="hover:text-gray-900 transition-colors" aria-label="Search">
                    <i class="ti ti-search text-[18px]"></i>
                </button>

                <a href="#" class="hover:text-gray-900 transition-colors" aria-label="Account">
                    <i class="ti ti-user text-[18px]"></i>
                </a>

                {{-- Cart Component --}}
                @livewire('cart')

                {{-- Admin Link - Only show for admin users --}}
                @auth
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" 
                           class="bg-[#c8622a] hover:bg-[#a84d1f] text-white text-xs px-3 py-1.5 rounded-lg transition-colors hidden md:inline-block">
                           📊 Admin
                        </a>
                    @endif
                @endauth

                <button class="md:hidden hover:text-gray-900 transition-colors ml-1" aria-label="Menu">
                    <i class="ti ti-menu-2 text-[20px]"></i>
                </button>
            </div>
        </div>
    </header>

    <main>
        {{-- Automatically detects full-page Livewire components or legacy Blade pages --}}
        @if(isset($slot))
            {{ $slot }}
        @else
            @yield('content')
        @endif
    </main>

    {{-- Trust bar --}}
    <div class="bg-white border-t border-b border-purple-100">
        <div class="max-w-7xl mx-auto grid grid-cols-2 md:grid-cols-4 divide-x divide-y md:divide-y-0 divide-purple-100">
            <div class="flex flex-col items-center text-center px-6 py-5">
                <i class="ti ti-truck text-[22px] text-[#6d28d9] mb-1.5"></i>
                <h4 class="text-[12px] font-medium text-gray-800">Nationwide delivery</h4>
                <p class="text-[11px] text-gray-400 mt-0.5">Lagos, Abuja, PH & more</p>
            </div>
            <div class="flex flex-col items-center text-center px-6 py-5">
                <i class="ti ti-shield-check text-[22px] text-[#6d28d9] mb-1.5"></i>
                <h4 class="text-[12px] font-medium text-gray-800">Secure checkout</h4>
                <p class="text-[11px] text-gray-400 mt-0.5">Paystack-powered payments</p>
            </div>
            <div class="flex flex-col items-center text-center px-6 py-5">
                <i class="ti ti-refresh text-[22px] text-[#6d28d9] mb-1.5"></i>
                <h4 class="text-[12px] font-medium text-gray-800">Easy returns</h4>
                <p class="text-[11px] text-gray-400 mt-0.5">7-day hassle-free policy</p>
            </div>
            <div class="flex flex-col items-center text-center px-6 py-5">
                <i class="ti ti-headset text-[22px] text-[#6d28d9] mb-1.5"></i>
                <h4 class="text-[12px] font-medium text-gray-800">Customer support</h4>
                <p class="text-[11px] text-gray-400 mt-0.5">WhatsApp & live chat</p>
            </div>
        </div>
    </div>

    {{-- Newsletter banner --}}
    <div class="bg-[#1e1b4b] mx-4 md:mx-8 my-8 rounded-xl px-6 md:px-8 py-7 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-white text-[17px] font-medium">First order? Get 10% off 🎉</h3>
            <p class="text-white/60 text-[13px] mt-1">Sign up with your email and receive a discount code instantly.</p>
        </div>
        <button class="shrink-0 bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-[13px] font-medium px-5 py-2.5 rounded-lg transition-colors">
            Claim offer
        </button>
    </div>

    {{-- Footer --}}
    <footer class="bg-white border-t border-purple-100">
        <div class="max-w-7xl mx-auto px-5 py-10 grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="col-span-2 md:col-span-1">
                <img src="{{ asset('images/katala-logo.jpg') }}" alt="Katala Home" class="h-8 w-auto">
                <p class="text-[12px] text-gray-400 leading-relaxed mt-2 max-w-[220px]">
                    Quality homeware for every Nigerian household. Shop beddings, bathroom, kitchenware & home essentials online.
                </p>
            </div>
            <div>
                <h5 class="text-[12px] font-medium text-gray-800 mb-3">Shop</h5>
                <div class="space-y-2">
                    <a href="#" class="block text-[12px] text-gray-400 hover:text-[#6d28d9] transition-colors">Beddings</a>
                    <a href="#" class="block text-[12px] text-gray-400 hover:text-[#6d28d9] transition-colors">Bathroom</a>
                    <a href="#" class="block text-[12px] text-gray-400 hover:text-[#6d28d9] transition-colors">Kitchenware</a>
                    <a href="#" class="block text-[12px] text-gray-400 hover:text-[#6d28d9] transition-colors">Home Essentials</a>
                </div>
            </div>
            <div>
                <h5 class="text-[12px] font-medium text-gray-800 mb-3">Help</h5>
                <div class="space-y-2">
                    <a href="#" class="block text-[12px] text-gray-400 hover:text-[#6d28d9] transition-colors">Track order</a>
                    <a href="#" class="block text-[12px] text-gray-400 hover:text-[#6d28d9] transition-colors">Returns</a>
                    <a href="#" class="block text-[12px] text-gray-400 hover:text-[#6d28d9] transition-colors">FAQs</a>
                    <a href="#" class="block text-[12px] text-gray-400 hover:text-[#6d28d9] transition-colors">Contact us</a>
                </div>
            </div>
            <div>
                <h5 class="text-[12px] font-medium text-gray-800 mb-3">Company</h5>
                <div class="space-y-2">
                    <a href="#" class="block text-[12px] text-gray-400 hover:text-[#6d28d9] transition-colors">About</a>
                    <a href="#" class="block text-[12px] text-gray-400 hover:text-[#6d28d9] transition-colors">Instagram</a>
                    <a href="#" class="block text-[12px] text-gray-400 hover:text-[#6d28d9] transition-colors">Privacy policy</a>
                    <a href="#" class="block text-[12px] text-gray-400 hover:text-[#6d28d9] transition-colors">Terms</a>
                </div>
            </div>
        </div>

        <div class="border-t border-purple-100 px-5 py-4 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-[11px] text-gray-400">© {{ date('Y') }} Katala Home. All rights reserved.</p>
            <div class="flex gap-2">
                <span class="bg-purple-50 border border-purple-100 rounded px-2 py-1 text-[10px] text-purple-500">Paystack</span>
                <span class="bg-purple-50 border border-purple-100 rounded px-2 py-1 text-[10px] text-purple-500">Bank transfer</span>
                <span class="bg-purple-50 border border-purple-100 rounded px-2 py-1 text-[10px] text-purple-500">USSD</span>
            </div>
        </div>
    </footer>

    @livewireScripts
    @stack('scripts')
</body>
</html>