<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>
            </div>

            <div class="flex items-center">
                <a href="{{ route('shop.index') }}" class="me-4 text-sm font-medium text-gray-600 hover:text-gray-900">Shop</a>

                <!-- Cart Link -->
                <a href="{{ route('cart.index') }}" class="me-4 text-sm font-medium text-gray-600 hover:text-gray-900">
                    Cart ({{ Cart::count() }})
                </a>

                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="ms-4 text-sm font-medium text-gray-600 hover:text-gray-900">Register</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </div>
</nav>