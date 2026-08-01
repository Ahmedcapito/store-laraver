@extends('layouts.app')
@section('title', 'المتجر')
@section('content')

<div class="flex flex-col md:flex-row gap-8">
    <aside class="md:w-56 flex-shrink-0">
        <form method="GET" class="mb-6">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="ابحث عن منتج..."
                   class="w-full border rounded-lg px-3 py-2 text-sm mb-2">
            <button class="w-full bg-gray-800 text-white text-sm py-2 rounded-lg">بحث</button>
        </form>

        <h3 class="font-bold text-sm text-gray-500 mb-2">الأقسام</h3>
        <ul class="space-y-1 text-sm">
            <li><a href="{{ route('shop.index') }}" class="{{ !request('category') ? 'text-indigo-600 font-bold' : 'text-gray-700' }}">الكل</a></li>
            @foreach ($categories as $cat)
                <li>
                    <a href="{{ route('shop.index', ['category' => $cat->id]) }}"
                       class="{{ request('category') == $cat->id ? 'text-indigo-600 font-bold' : 'text-gray-700' }}">
                        {{ $cat->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </aside>

    <div class="flex-1">
        <h1 class="text-2xl font-black mb-6">🛍️ منتجاتنا</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($products as $product)
                <a href="{{ route('shop.show', $product) }}" class="bg-white border rounded-xl overflow-hidden hover:shadow-md transition">
                    <div class="h-40 bg-gray-100 flex items-center justify-center text-4xl">
                        @if ($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" class="h-full w-full object-cover">
                        @else
                            📦
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-gray-800">{{ $product->name }}</h3>
                        <p class="text-xs text-gray-400 mb-2">{{ $product->category->name ?? '' }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-indigo-600 font-black">{{ number_format($product->price, 2) }} ج.م</span>
                            @if (!$product->inStock())
                                <span class="text-xs text-red-500">نفدت الكمية</span>
                            @endif
                        </div>
                    </div>
                </a>
            @empty
                <p class="text-gray-500 col-span-3">مفيش منتجات حالياً.</p>
            @endforelse
        </div>

        <div class="mt-8">{{ $products->links() }}</div>
    </div>
</div>
@endsection
