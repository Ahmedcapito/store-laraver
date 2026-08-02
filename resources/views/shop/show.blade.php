@extends('layouts.app')
@section('title', $product->name)
@section('content')

<div class="grid md:grid-cols-2 gap-10">
    <div class="h-80 bg-gray-100 rounded-xl flex items-center justify-center text-6xl p-4">
        @if ($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" class="h-full w-full object-contain">
        @else
            📦
        @endif
    </div>

    <div>
        <p class="text-sm text-indigo-600 font-medium mb-1">{{ $product->category->name ?? '' }}</p>
        <h1 class="text-3xl font-black mb-3">{{ $product->name }}</h1>
        <p class="text-2xl text-indigo-600 font-black mb-4">{{ number_format($product->price, 2) }} ج.م</p>
        <p class="text-gray-600 mb-6">{{ $product->description }}</p>

        @if ($product->inStock())
            <form method="POST" action="{{ route('cart.add', $product) }}" class="flex items-center gap-3">
                @csrf
                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                       class="w-20 border rounded-lg px-3 py-2">
                <button class="bg-indigo-600 text-white px-6 py-2.5 rounded-lg font-medium hover:bg-indigo-700">
                    أضف للسلة
                </button>
            </form>
            <p class="text-xs text-gray-400 mt-2">متبقي {{ $product->stock }} قطعة</p>
        @else
            <p class="text-red-500 font-medium">نفدت الكمية حالياً</p>
        @endif
    </div>
</div>

@if ($related->count())
    <div class="mt-14">
        <h2 class="text-xl font-bold mb-4">منتجات مشابهة</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach ($related as $r)
                <a href="{{ route('shop.show', $r) }}" class="bg-white border rounded-xl p-4 hover:shadow-md">
                    <div class="h-24 bg-gray-100 rounded-lg mb-2 flex items-center justify-center text-2xl p-2">
                        @if ($r->image)
                            <img src="{{ asset('storage/'.$r->image) }}" class="h-full w-full object-contain">
                        @else
                            📦
                        @endif
                    </div>
                    <p class="font-medium text-sm">{{ $r->name }}</p>
                    <p class="text-indigo-600 text-sm font-bold">{{ number_format($r->price, 2) }} ج.م</p>
                </a>
            @endforeach
        </div>
    </div>
@endif
@endsection