@extends('layouts.app')
@section('title', 'Shop')

@section('hero')
<div class="relative h-[420px] w-full flex items-center justify-center text-center overflow-hidden">
    <img src="{{ asset('homePage.jpeg') }}"
         alt="Store banner" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/50"></div>

    <div class="relative z-10 px-4" dir="ltr">
        <p class="text-indigo-300 font-medium tracking-widest text-sm uppercase mb-3">New Collection</p>
        <h1 class="text-4xl md:text-5xl font-black text-white mb-4">Welcome to {{ config('app.name') }}</h1>
        <p class="text-gray-200 max-w-xl mx-auto mb-8">Discover quality products at the best prices, handpicked just for you.</p>
        <a href="#products" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-8 py-3 rounded-lg transition">
            Shop Now
        </a>
    </div>
</div>
@endsection

@section('content')
<div id="products" dir="ltr" class="text-left">
<div class="flex flex-col md:flex-row gap-8">
    <aside class="md:w-56 flex-shrink-0">
        <form method="GET" class="mb-6">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search for a product..."
                   class="w-full border rounded-lg px-3 py-2 text-sm mb-2">
            <button class="w-full bg-gray-800 text-white text-sm py-2 rounded-lg">Search</button>
        </form>

        <h3 class="font-bold text-sm text-gray-500 mb-2">Categories</h3>
        <ul class="space-y-1 text-sm">
            <li><a href="{{ route('shop.index') }}" class="{{ !request('category') ? 'text-indigo-600 font-bold' : 'text-gray-700' }}">All</a></li>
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
        <h2 class="text-2xl font-black mb-6"> Our Products</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($products as $product)
                <a href="{{ route('shop.show', $product) }}" class="bg-white border rounded-xl overflow-hidden hover:shadow-md transition">
                    <div class="h-48 bg-gray-100 flex items-center justify-center text-4xl p-3">
                        @if ($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" class="h-full w-full object-contain">
                        @else
                            📦
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-gray-800">{{ $product->name }}</h3>
                        <p class="text-xs text-gray-400 mb-2">{{ $product->category->name ?? '' }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-indigo-600 font-black">{{ number_format($product->price, 2) }} EGP</span>
                            @if (!$product->inStock())
                                <span class="text-xs text-red-500">Out of stock</span>
                            @endif
                        </div>
                    </div>
                </a>
            @empty
                <p class="text-gray-500 col-span-3">No products available right now.</p>
            @endforelse
        </div>

        <div class="mt-8">{{ $products->links() }}</div>
    </div>
</div>
</div>
@endsection