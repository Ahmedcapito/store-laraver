@extends('layouts.app')
@section('title', 'تسجيل الدخول')
@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-sm border">
    <h1 class="text-2xl font-bold mb-6">تسجيل الدخول</h1>

    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 px-4 py-3 rounded-lg text-sm">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">البريد الإلكتروني</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">كلمة المرور</label>
            <input type="password" name="password" required
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
        </div>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="remember"> تذكرني
        </label>
        <button class="w-full bg-indigo-600 text-white py-2.5 rounded-lg font-medium hover:bg-indigo-700">دخول</button>
    </form>

    <p class="text-sm text-gray-500 mt-4">مفيش حساب؟ <a href="{{ route('register') }}" class="text-indigo-600 font-medium">اعمل حساب جديد</a></p>

    <!-- <div class="mt-6 text-xs text-gray-400 border-t pt-3">
        بيانات تجريبية: admin2@store.test / password (أدمن) — user@store.test / password (يوزر)
    </div> -->
</div>
@endsection
