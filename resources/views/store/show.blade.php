@extends('layouts.app')
@section('title', $product->name)

@section('content')
<a href="{{ route('store.index') }}" class="text-sm font-bold text-[#7b93a8] hover:text-[#c4372f]">← back to the collection</a>

<section class="mt-4 grid md:grid-cols-2 gap-10">
    <div class="stitch p-3 bg-white rounded-lg">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full object-cover rounded">
    </div>
    <div>
        <p class="text-xs uppercase tracking-widest text-[#7b93a8] font-bold">{{ $product->category->name }}</p>
        <h1 class="serif text-4xl font-bold mt-1">{{ $product->name }}</h1>
        <p class="font-mono text-3xl text-[#c4372f] font-bold mt-3">₱{{ number_format($product->price, 2) }}</p>

        @if($product->sizes)
            <div class="mt-5 flex gap-2 flex-wrap">
                @foreach(explode(',', $product->sizes) as $size)
                    <span class="border-2 border-[#14161c] px-3 py-1 text-sm font-bold rounded">{{ trim($size) }}</span>
                @endforeach
            </div>
        @endif

        <p class="mt-6 leading-relaxed text-slate-700">{{ $product->description }}</p>

        <p class="mt-6 text-sm font-bold">
            @if($product->stock > 0)
                <span class="text-emerald-700">● {{ $product->stock }} in stock</span>
            @else
                <span class="text-[#c4372f]">● Sold out — gone with the rain</span>
            @endif
        </p>
    </div>
</section>

@if($related->count())
<h2 class="serif text-2xl font-bold mt-16 mb-4">You might also feel like…</h2>
<div class="grid grid-cols-2 md:grid-cols-4 gap-5">
    @foreach($related as $r)
        <a href="{{ route('store.show', $r) }}" class="card block bg-white p-2 rounded-md shadow">
            <img src="{{ $r->image_url }}" class="aspect-[3/4] w-full object-cover" alt="{{ $r->name }}">
            <p class="serif font-bold mt-2 text-sm">{{ $r->name }}</p>
        </a>
    @endforeach
</div>
@endif
@endsection
