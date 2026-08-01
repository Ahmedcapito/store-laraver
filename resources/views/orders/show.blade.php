@extends('layouts.app')
@section('title', 'تفاصيل الطلب #'.$order->id)
@section('content')

@php
$statusLabels = ['pending' => 'معلق', 'processing' => 'قيد التنفيذ', 'completed' => 'مكتمل', 'cancelled' => 'ملغي'];
@endphp

<h1 class="text-2xl font-black mb-6">تفاصيل الطلب #{{ $order->id }}</h1>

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

    <div class="bg-white border rounded-xl p-6 h-fit space-y-2 text-sm">
        <p><span class="text-gray-500">الحالة:</span> <span class="font-bold">{{ $statusLabels[$order->status] }}</span></p>
        <p><span class="text-gray-500">الاسم:</span> {{ $order->name }}</p>
        <p><span class="text-gray-500">الهاتف:</span> {{ $order->phone }}</p>
        <p><span class="text-gray-500">العنوان:</span> {{ $order->address }}</p>
        @if ($order->notes)
            <p><span class="text-gray-500">ملاحظات:</span> {{ $order->notes }}</p>
        @endif
    </div>
</div>
@endsection
