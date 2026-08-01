@extends('layouts.app')
@section('title', 'إنشاء حساب')
@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-sm border">
    <h1 class="text-2xl font-bold mb-6">إنشاء حساب جديد</h1>

    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 px-4 py-3 rounded-lg text-sm">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">الاسم</label>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">البريد الإلكتروني</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">كلمة المرور</label>
            <input type="password" name="password" required
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">تأكيد كلمة المرور</label>
            <input type="password" name="password_confirmation" required
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
        </div>
        <button class="w-full bg-indigo-600 text-white py-2.5 rounded-lg font-medium hover:bg-indigo-700">إنشاء الحساب</button>
    </form>

    <p class="text-sm text-gray-500 mt-4">عندك حساب؟ <a href="{{ route('login') }}" class="text-indigo-600 font-medium">سجل دخول</a></p>
</div>
@endsection
