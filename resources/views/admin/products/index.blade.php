@extends('layouts.admin')
@section('title', 'المنتجات')
@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-black">المنتجات</h1>
    <a href="{{ route('admin.products.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm">+ منتج جديد</a>
</div>

<form method="GET" class="mb-4">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="ابحث عن منتج..." class="border rounded-lg px-3 py-2 text-sm w-64">
</form>

<div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500">
            <tr>
                <th class="text-right px-4 py-3">الاسم</th>
                <th class="px-4 py-3">القسم</th>
                <th class="px-4 py-3">السعر</th>
                <th class="px-4 py-3">المخزون</th>
                <th class="px-4 py-3">مفعل؟</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach ($products as $product)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $product->name }}</td>
                    <td class="px-4 py-3 text-center">{{ $product->category->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-center">{{ number_format($product->price, 2) }} ج.م</td>
                    <td class="px-4 py-3 text-center">{{ $product->stock }}</td>
                    <td class="px-4 py-3 text-center">{{ $product->is_active ? '✅' : '❌' }}</td>
                    <td class="px-4 py-3 text-center flex gap-3 justify-center">
                        <a href="{{ route('admin.products.edit', $product) }}" class="text-indigo-600">تعديل</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('متأكد؟')">
                            @csrf @method('DELETE')
                            <button class="text-red-500">حذف</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $products->links() }}</div>
@endsection
