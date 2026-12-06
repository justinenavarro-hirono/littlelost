@extends('layouts.app')
@section('title', 'Backroom')

@section('content')
<h1 class="serif text-3xl font-bold">The Backroom</h1>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-5">
    @foreach(['products'=>'Products','categories'=>'Categories','images'=>'With images','soldout'=>'Sold out'] as $k=>$label)
        <div class="stitch bg-white rounded-xl p-4">
            <p class="text-3xl serif font-bold">{{ $stats[$k] }}</p>
            <p class="text-xs uppercase tracking-widest text-[#7b93a8] font-bold">{{ $label }}</p>
        </div>
    @endforeach
</div>

{{-- add category --}}
<form method="POST" action="{{ route('categories.store') }}" class="mt-6 flex gap-2">
    @csrf
    <input name="name" placeholder="New category (Hoodies, Tees…)" class="border rounded-lg px-3 py-2 text-sm flex-1" required>
    <button class="bg-[#14161c] text-white px-4 rounded-lg text-sm font-bold">+ Category</button>
</form>

{{-- CREATE --}}
<form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data"
      class="mt-6 bg-white stitch rounded-2xl p-5 grid sm:grid-cols-2 gap-3">
    @csrf
    <h2 class="serif font-bold text-xl sm:col-span-2">Upload a new piece</h2>
    <input type="text" name="name" placeholder="Product name" required class="border rounded-lg px-3 py-2 text-sm">
    <select name="category_id" required class="border rounded-lg px-3 py-2 text-sm">
        <option value="">Category…</option>
        @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>{{ $c->name }}</option>
        @endforeach
    </select>
    <input type="number" step="0.01" name="price" placeholder="Price (₱)" required class="border rounded-lg px-3 py-2 text-sm">
    <input type="number" name="stock" placeholder="Stock" required class="border rounded-lg px-3 py-2 text-sm">
    <input type="text" name="sizes" placeholder="Sizes e.g. S,M,L,XL" class="border rounded-lg px-3 py-2 text-sm sm:col-span-2">
    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" required class="border rounded-lg px-3 py-2 text-sm sm:col-span-2">
    <textarea name="description" placeholder="Description" required rows="3" class="border rounded-lg px-3 py-2 text-sm sm:col-span-2"></textarea>
    <button class="bg-[#c4372f] hover:bg-[#a52c25] text-white py-2 rounded-lg font-bold text-sm sm:col-span-2">+ Upload product</button>
</form>

{{-- TABLE --}}
<div class="mt-8 bg-white rounded-xl border overflow-x-auto">
    <table class="w-full text-left text-xs">
        <thead class="bg-[#dfe5ea] font-bold uppercase text-slate-600">
            <tr><th class="p-3">Image</th><th class="p-3">Name</th><th class="p-3">Category</th><th class="p-3">Price</th><th class="p-3">Stock</th><th class="p-3 text-right">Actions</th></tr>
        </thead>
        <tbody class="divide-y">
        @forelse($products as $p)
            <tr>
                <td class="p-3"><img src="{{ $p->image_url }}" class="w-14 h-14 object-cover rounded border" alt="{{ $p->name }}"></td>
                <td class="p-3 font-bold">{{ $p->name }}</td>
                <td class="p-3">{{ $p->category->name }}</td>
                <td class="p-3 font-mono">₱{{ number_format($p->price, 2) }}</td>
                <td class="p-3">{{ $p->stock }}</td>
                <td class="p-3 text-right space-x-3">
                    <a href="{{ route('products.edit', $p) }}" class="text-indigo-600 font-bold hover:underline">Edit</a>
                    <form method="POST" action="{{ route('products.destroy', $p) }}" class="inline"
                          onsubmit="return confirm('Delete this product?')">
                        @csrf @method('DELETE')
                        <button class="text-[#c4372f] font-bold hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="p-8 text-center text-slate-400">No products yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
