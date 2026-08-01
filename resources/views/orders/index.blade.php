@extends('layouts.app')
@section('title', 'طلباتي')
@section('content')

<h1 class="text-2xl font-black mb-6">📦 طلباتي</h1>

@php
$statusLabels = ['pending' => 'معلق', 'processing' => 'قيد التنفيذ', 'completed' => 'مكتمل', 'cancelled' => 'ملغي'];
$statusColors = ['pending' => 'bg-yellow-100 text-yellow-700', 'processing' => 'bg-blue-100 text-blue-700', 'completed' => 'bg-green-100 text-green-700', 'cancelled' => 'bg-red-100 text-red-700'];
@endphp

@if ($orders->isEmpty())
    <p class="text-gray-500">لسه معملتش أي طلبات. <a href="{{ route('shop.index') }}" class="text-indigo-600">تسوق الآن</a></p>
@else
    <div class="bg-white border rounded-xl overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="text-right px-4 py-3">رقم الطلب</th>
                    <th class="px-4 py-3">التاريخ</th>
                    <th class="px-4 py-3">الإجمالي</th>
                    <th class="px-4 py-3">الحالة</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($orders as $order)
                    <tr>
                        <td class="px-4 py-3 font-medium">#{{ $order->id }}</td>
                        <td class="px-4 py-3 text-center">{{ $order->created_at->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 text-center font-bold">{{ number_format($order->total, 2) }} ج.م</td>
                        <td class="px-4 py-3 text-center">
                            <span class="{{ $statusColors[$order->status] }} text-xs px-2 py-1 rounded-full">{{ $statusLabels[$order->status] }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('orders.show', $order) }}" class="text-indigo-600">تفاصيل</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
@endif
@endsection
