@extends('layouts.admin')
@section('title', 'الرئيسية')
@section('content')

<h1 class="text-2xl font-black mb-6">لوحة التحكم</h1>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white border rounded-xl p-5">
        <p class="text-gray-400 text-sm">المنتجات</p>
        <p class="text-2xl font-black">{{ $stats['products'] }}</p>
    </div>
    <div class="bg-white border rounded-xl p-5">
        <p class="text-gray-400 text-sm">الطلبات</p>
        <p class="text-2xl font-black">{{ $stats['orders'] }}</p>
    </div>
    <div class="bg-white border rounded-xl p-5">
        <p class="text-gray-400 text-sm">المستخدمين</p>
        <p class="text-2xl font-black">{{ $stats['users'] }}</p>
    </div>
    <div class="bg-white border rounded-xl p-5">
        <p class="text-gray-400 text-sm">الإيرادات</p>
        <p class="text-2xl font-black">{{ number_format($stats['revenue'], 2) }} ج.م</p>
    </div>
</div>

<div class="bg-white border rounded-xl p-6">
    <h2 class="font-bold mb-4">أحدث الطلبات ({{ $stats['pending_orders'] }} معلق)</h2>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500">
            <tr>
                <th class="text-right px-3 py-2">رقم</th>
                <th class="px-3 py-2">العميل</th>
                <th class="px-3 py-2">الإجمالي</th>
                <th class="px-3 py-2">الحالة</th>
                <th class="px-3 py-2"></th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach ($latestOrders as $order)
                <tr>
                    <td class="px-3 py-2">#{{ $order->id }}</td>
                    <td class="px-3 py-2 text-center">{{ $order->user->name ?? '-' }}</td>
                    <td class="px-3 py-2 text-center">{{ number_format($order->total, 2) }} ج.م</td>
                    <td class="px-3 py-2 text-center">{{ $order->status }}</td>
                    <td class="px-3 py-2 text-center"><a href="{{ route('admin.orders.show', $order) }}" class="text-indigo-600">عرض</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
