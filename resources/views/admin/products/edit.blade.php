@extends('layouts.admin')
@section('title', 'تعديل منتج')
@section('content')

<h1 class="text-2xl font-black mb-6">تعديل: {{ $product->name }}</h1>

<div class="bg-white border rounded-xl p-6 max-w-2xl">
    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 px-4 py-3 rounded-lg text-sm">
            @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf @method('PUT')
        @include('admin.products._form')
        <button class="bg-indigo-600 text-white px-6 py-2.5 rounded-lg font-medium">حفظ التعديلات</button>
    </form>
</div>
@endsection
