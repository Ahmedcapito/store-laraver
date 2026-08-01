@extends('layouts.app')
@section('title', 'إتمام الشراء')
@section('content')

<h1 class="text-2xl font-black mb-6">إتمام الشراء</h1>

<div class="grid md:grid-cols-3 gap-8">
    <div class="md:col-span-2 bg-white border rounded-xl p-6">
        @if ($errors->any())
            <div class="mb-4 bg-red-100 text-red-700 px-4 py-3 rounded-lg text-sm">
                @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">الاسم بالكامل</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">رقم الهاتف</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">العنوان بالتفصيل</label>
                <textarea name="address" required rows="3" class="w-full border rounded-lg px-3 py-2">{{ old('address') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">ملاحظات (اختياري)</label>
                <textarea name="notes" rows="2" class="w-full border rounded-lg px-3 py-2">{{ old('notes') }}</textarea>
            </div>
            <button class="w-full bg-indigo-600 text-white py-3 rounded-lg font-medium hover:bg-indigo-700">تأكيد الطلب (الدفع عند الاستلام)</button>
        </form>
    </div>

    <div class="bg-white border rounded-xl p-6 h-fit">
        <h2 class="font-bold mb-4">ملخص الطلب</h2>
        @foreach ($cart['items'] as $item)
            <div class="flex justify-between text-sm mb-2">
                <span>{{ $item['product']->name }} × {{ $item['quantity'] }}</span>
                <span>{{ number_format($item['subtotal'], 2) }} ج.م</span>
            </div>
        @endforeach
        <hr class="my-3">
        <div class="flex justify-between font-bold">
            <span>الإجمالي</span>
            <span>{{ number_format($cart['total'], 2) }} ج.م</span>
        </div>
    </div>
</div>
@endsection
