@extends('layouts.admin')
@section('title', 'الطلبات')
@section('content')

@php
$statusLabels = ['pending' => 'معلق', 'processing' => 'قيد التنفيذ', 'completed' => 'مكتمل', 'cancelled' => 'ملغي'];
@endphp

<h1 class="text-2xl font-black mb-6">الطلبات</h1>

<form method="GET" class="mb-4 flex gap-2">
    <select name="status" class="border rounded-lg px-3 py-2 text-sm" onchange="this.form.submit()">
        <option value="">كل الحالات</option>
        @foreach ($statusLabels as $key => $label)
            <option value="{{ $key }}" @selected(request('status') == $key)>{{ $label }}</option>
        @endforeach
    </select>
</form>

<div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500">
            <tr>
                <th class="text-right px-4 py-3">رقم</th>
                <th class="px-4 py-3">العميل</th>
                <th class="px-4 py-3">التاريخ</th>
                <th class="px-4 py-3">الإجمالي</th>
                <th class="px-4 py-3">الحالة</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach ($orders as $order)
                <tr>
                    <td class="px-4 py-3">#{{ $order->id }}</td>
                    <td class="px-4 py-3 text-center">{{ $order->user->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-center">{{ $order->created_at->format('Y-m-d') }}</td>
                    <td class="px-4 py-3 text-center font-bold">{{ number_format($order->total, 2) }} ج.م</td>
                    <td class="px-4 py-3 text-center">{{ $statusLabels[$order->status] }}</td>
                    <td class="px-4 py-3 text-center"><a href="{{ route('admin.orders.show', $order) }}" class="text-indigo-600">عرض</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $orders->links() }}</div>
@endsection
