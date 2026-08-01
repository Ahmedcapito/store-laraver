@extends('layouts.admin')
@section('title', 'تفاصيل الطلب')
@section('content')

@php
$statusLabels = ['pending' => 'معلق', 'processing' => 'قيد التنفيذ', 'completed' => 'مكتمل', 'cancelled' => 'ملغي'];
@endphp

<h1 class="text-2xl font-black mb-6">الطلب #{{ $order->id }}</h1>

<div class="grid md:grid-cols-3 gap-8">
    <div class="md:col-span-2 bg-white border rounded-xl p-6">
        <h2 class="font-bold mb-4">المنتجات</h2>
        @foreach ($order->items as $item)
            <div class="flex justify-between text-sm mb-2 border-b pb-2">
                <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                <span>{{ number_format($item->price * $item->quantity, 2) }} ج.م</span>
            </div>
        @endforeach
        <div class="flex justify-between font-bold mt-4">
            <span>الإجمالي</span>
            <span>{{ number_format($order->total, 2) }} ج.م</span>
        </div>
    </div>

    <div class="bg-white border rounded-xl p-6 h-fit space-y-3 text-sm">
        <p><span class="text-gray-500">العميل:</span> {{ $order->user->name ?? '-' }}</p>
        <p><span class="text-gray-500">الاسم:</span> {{ $order->name }}</p>
        <p><span class="text-gray-500">الهاتف:</span> {{ $order->phone }}</p>
        <p><span class="text-gray-500">العنوان:</span> {{ $order->address }}</p>
        @if ($order->notes)
            <p><span class="text-gray-500">ملاحظات:</span> {{ $order->notes }}</p>
        @endif

        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="pt-3 border-t">
            @csrf @method('PUT')
            <label class="block text-sm font-medium mb-1">تغيير الحالة</label>
            <select name="status" class="w-full border rounded-lg px-3 py-2 mb-2">
                @foreach ($statusLabels as $key => $label)
                    <option value="{{ $key }}" @selected($order->status == $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="w-full bg-indigo-600 text-white py-2 rounded-lg text-sm">تحديث الحالة</button>
        </form>
    </div>
</div>
@endsection
