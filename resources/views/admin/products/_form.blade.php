<div>
    <label class="block text-sm font-medium mb-1">اسم المنتج</label>
    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required class="w-full border rounded-lg px-3 py-2">
</div>
<div>
    <label class="block text-sm font-medium mb-1">القسم</label>
    <select name="category_id" class="w-full border rounded-lg px-3 py-2">
        <option value="">بدون قسم</option>
        @foreach ($categories as $cat)
            <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id ?? '') == $cat->id)>{{ $cat->name }}</option>
        @endforeach
    </select>
</div>
<div>
    <label class="block text-sm font-medium mb-1">الوصف</label>
    <textarea name="description" rows="3" class="w-full border rounded-lg px-3 py-2">{{ old('description', $product->description ?? '') }}</textarea>
</div>
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">السعر</label>
        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price ?? '') }}" required class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">الكمية بالمخزون</label>
        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required class="w-full border rounded-lg px-3 py-2">
    </div>
</div>
<div>
    <label class="block text-sm font-medium mb-1">صورة المنتج</label>
    <input type="file" name="image" class="w-full border rounded-lg px-3 py-2">
</div>
<label class="flex items-center gap-2 text-sm">
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))> مفعل ويظهر في المتجر
</label>
