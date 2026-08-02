<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Tajawal', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

    <nav class="bg-white border-b shadow-sm">
        <div class="max-w-6xl mx-auto px-4 flex items-center justify-between h-16">

            <div class="flex items-center gap-4 text-sm font-medium">
                <a href="{{ route('shop.index') }}" class="text-gray-700 hover:text-indigo-600">Home</a>
                <a href="{{ route('cart.index') }}" class="text-gray-700 hover:text-indigo-600 relative p-2" aria-label="Cart">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.836l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 1.87-4.712 2.25-7.174a.75.75 0 00-.734-.881H5.106M7.5 14.25L5.106 5.106M7.5 14.25L5.25 17.25m0 0a3 3 0 106 0m-6 0a3 3 0 006 0m6 0a3 3 0 106 0m-6 0a3 3 0 006 0" />
                    </svg>
                    @if (session('cart') && count(session('cart')) > 0)
                        <span class="absolute -top-1 -left-1 bg-indigo-600 text-white text-[10px] leading-none rounded-full w-4 h-4 flex items-center justify-center">{{ count(session('cart')) }}</span>
                    @endif
                </a>

                @auth
                    <a href="{{ route('orders.index') }}" class="text-gray-700 hover:text-indigo-600">My Orders</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-white bg-gray-800 hover:bg-gray-900 px-3 py-1.5 rounded-lg">Admin Dashboard</a>
                    @endif
                    <span class="text-gray-400">|</span>
                    <span class="text-gray-600">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-red-600 hover:text-red-800">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600">Login</a>
                    <a href="{{ route('register') }}" class="text-white bg-indigo-600 hover:bg-indigo-700 px-3 py-1.5 rounded-lg">Create Account</a>
                @endauth
            </div>
            <a href="{{ route('shop.index') }}" class="text-xl font-black text-indigo-600">{{ config('app.name') }}</a>
        </div>
    </nav>

    @hasSection('hero')
        @yield('hero')
    @endif

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-8">
        @if (session('success'))
            <div class="mb-6 bg-green-100 text-green-800 border border-green-300 px-4 py-3 rounded-lg">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-6 bg-red-100 text-red-800 border border-red-300 px-4 py-3 rounded-lg">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t py-6 text-center text-sm text-gray-500">
        &copy; {{ date('Y') }} {{ config('app.name') }} - All rights reserved
    </footer>
</body>
</html>