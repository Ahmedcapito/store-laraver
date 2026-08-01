@extends('layouts.admin')
@section('title', 'الأقسام')
@section('content')

<h1 class="text-2xl font-black mb-6">الأقسام</h1>

<div class="bg-white border rounded-xl p-6 mb-6 max-w-md">
    <form method="POST" action="{{ route('admin.categories.store') }}" class="flex gap-2">
        @csrf
        <input type="text" name="name" placeholder="اسم القسم الجديد" required class="flex-1 border rounded-lg px-3 py-2">
        <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg">إضافة</button>
    </form>
    @error('name')<p class="text-red-500 text-xs mt-2">{{ $message }}</p>@enderror
</div>

<div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500">
            <tr>
                <th class="text-right px-4 py-3">الاسم</th>
                <th class="px-4 py-3">عدد المنتجات</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach ($categories as $cat)
                <tr>
                    <td class="px-4 py-3">
                        <form method="POST" action="{{ route('admin.categories.update', $cat) }}" class="flex gap-2">
                            @csrf @method('PUT')
                            <input type="text" name="name" value="{{ $cat->name }}" class="border rounded px-2 py-1 text-sm">
                            <button class="text-indigo-600 text-xs">حفظ</button>
                        </form>
                    </td>
                    <td class="px-4 py-3 text-center">{{ $cat->products_count }}</td>
                    <td class="px-4 py-3 text-center">
                        <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('متأكد؟')">
                            @csrf @method('DELETE')
                            <button class="text-red-500 text-xs">حذف</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $categories->links() }}</div>
@endsection
