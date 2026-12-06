@extends('layouts.app')
@section('title', 'Edit ' . $product->name)

@section('content')
<h1 class="serif text-3xl font-bold">Mend "{{ $product->name }}"</h1>

<form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data"
      class="mt-6 bg-white stitch rounded-2xl p-5 grid sm:grid-cols-2 gap-3">
    @csrf @method('PUT')
    <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="border rounded-lg px-3 py-2 text-sm">
    <select name="category_id" required class="border rounded-lg px-3 py-2 text-sm">
        @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
        @endforeach
    </select>
    <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required class="border rounded-lg px-3 py-2 text-sm">
    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required class="border rounded-lg px-3 py-2 text-sm">
    <input type="text" name="sizes" value="{{ old('sizes', $product->sizes) }}" placeholder="Sizes" class="border rounded-lg px-3 py-2 text-sm sm:col-span-2">

    <div class="sm:col-span-2 flex items-center gap-4">
        <img src="{{ $product->image_url }}" class="w-24 h-24 object-cover rounded border" alt="current photo">
        <div>
            <p class="text-xs font-bold mb-1">Replace photo (optional)</p>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="text-sm">
        </div>
    </div>

    <textarea name="description" rows="4" required class="border rounded-lg px-3 py-2 text-sm sm:col-span-2">{{ old('description', $product->description) }}</textarea>
    <button class="bg-[#14161c] text-white py-2 rounded-lg font-bold text-sm">Save changes</button>
    <a href="{{ route('products.index') }}" class="text-center py-2 text-sm font-bold text-[#7b93a8]">Cancel</a>
</form>
@endsection
