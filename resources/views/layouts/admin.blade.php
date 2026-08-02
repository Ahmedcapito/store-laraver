<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">
    <style> body { font-family: 'Tajawal', sans-serif; } </style>
</head>
<body class="bg-gray-100 min-h-screen flex">

    <aside class="w-64 bg-gray-900 text-gray-200 flex-shrink-0 min-h-screen p-4">
        <a href="{{ route('admin.dashboard') }}" class="block text-xl font-black text-white mb-8">لوحة التحكم</a>
        <nav class="space-y-1 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 text-white' : '' }}">الرئيسية</a>
            <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.products.*') ? 'bg-gray-800 text-white' : '' }}">المنتجات</a>
            <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.categories.*') ? 'bg-gray-800 text-white' : '' }}">الأقسام</a>
            <a href="{{ route('admin.orders.index') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.orders.*') ? 'bg-gray-800 text-white' : '' }}">الطلبات</a>
            <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.users.*') ? 'bg-gray-800 text-white' : '' }}">المستخدمين</a>
            <hr class="border-gray-700 my-3">
            <a href="{{ route('shop.index') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-800">⬅ رجوع للمتجر</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-right px-3 py-2 rounded-lg hover:bg-gray-800 text-red-400">تسجيل الخروج</button>
            </form>
        </nav>
    </aside>

    <div class="flex-1 p-8">
        @if (session('success'))
            <div class="mb-6 bg-green-100 text-green-800 border border-green-300 px-4 py-3 rounded-lg">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-6 bg-red-100 text-red-800 border border-red-300 px-4 py-3 rounded-lg">{{ session('error') }}</div>
        @endif
        @yield('content')
    </div>

</body>
</html>
