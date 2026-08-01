@extends('layouts.app')
@section('title', 'سلة المشتريات')
@section('content')

<h1 class="text-2xl font-black mb-6">🛒 سلة المشتريات</h1>

@if (empty($cart['items']))
    <p class="text-gray-500">السلة فارغة. <a href="{{ route('shop.index') }}" class="text-indigo-600">تسوق الآن</a></p>
@else
    <div class="bg-white border rounded-xl overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="text-right px-4 py-3">المنتج</th>
                    <th class="px-4 py-3">السعر</th>
                    <th class="px-4 py-3">الكمية</th>
                    <th class="px-4 py-3">الإجمالي</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($cart['items'] as $item)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $item['product']->name }}</td>
                        <td class="px-4 py-3 text-center">{{ number_format($item['product']->price, 2) }} ج.م</td>
                        <td class="px-4 py-3 text-center">
                            <form method="POST" action="{{ route('cart.update', $item['product']) }}" class="flex items-center justify-center gap-2">
                                @csrf @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1"
                                       class="w-16 border rounded-lg px-2 py-1 text-center">
                                <button class="text-indigo-600 text-xs">تحديث</button>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-center font-bold">{{ number_format($item['subtotal'], 2) }} ج.م</td>
                        <td class="px-4 py-3 text-center">
                            <form method="POST" action="{{ route('cart.remove', $item['product']) }}">
                                @csrf @method('DELETE')
                                <button class="text-red-500 text-xs">حذف</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6 flex items-center justify-between bg-white border rounded-xl p-5">
        <span class="text-lg font-bold">الإجمالي: {{ number_format($cart['total'], 2) }} ج.م</span>
        @auth
            <a href="{{ route('checkout.index') }}" class="bg-indigo-600 text-white px-6 py-2.5 rounded-lg font-medium hover:bg-indigo-700">إتمام الشراء</a>
        @else
            <a href="{{ route('login') }}" class="bg-indigo-600 text-white px-6 py-2.5 rounded-lg font-medium hover:bg-indigo-700">سجل دخول لإتمام الشراء</a>
        @endauth
    </div>
@endif
@endsection
