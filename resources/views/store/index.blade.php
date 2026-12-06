@extends('layouts.app')
@section('title', 'Shop')

@section('content')
{{-- HERO --}}
<section class="bg-[#14161c] text-[#f3eee4] rounded-3xl p-8 md:p-12 grid md:grid-cols-2 gap-8 items-center overflow-hidden">
    <div>
        <p class="hand text-2xl text-[#7b93a8]">new season · "rainy day edit"</p>
        <h1 class="serif text-4xl md:text-6xl font-bold leading-tight mt-2">
            Some days<br>it just <em class="text-[#c4372f]">rains.</em>
        </h1>
        <p class="mt-4 text-[#dfe5ea]/80 max-w-md">Soft hoodies, quiet knits and oversized tees for the gentle, the moody and the wonderfully lost.</p>
        <a href="#catalog" class="inline-block mt-6 bg-[#c4372f] hover:bg-[#a52c25] px-6 py-3 rounded-full font-bold text-sm">Browse the collection ↓</a>
    </div>
    <div class="flex justify-center">
        {{-- original sad mascot --}}
        <svg viewBox="0 0 200 220" class="w-56 md:w-72">
            <ellipse cx="100" cy="205" rx="55" ry="8" fill="#000" opacity=".3"/>
            <circle cx="100" cy="100" r="80" fill="#f3eee4"/>
            <path d="M30 80 Q100 20 170 80 L170 60 Q100 -10 30 60Z" fill="#14161c"/>
            <circle cx="72" cy="105" r="9" fill="#14161c"/><circle cx="128" cy="105" r="9" fill="#14161c"/>
            <circle cx="75" cy="102" r="3" fill="#fff"/><circle cx="131" cy="102" r="3" fill="#fff"/>
            <path class="tear" d="M72 120 q-6 14 0 20 q6 -6 0 -20z" fill="#7b93a8"/>
            <path d="M82 150 Q100 140 118 150" stroke="#c4372f" stroke-width="3" fill="none" stroke-dasharray="5 4"/>
            <circle cx="55" cy="130" r="9" fill="#e8a39a" opacity=".6"/><circle cx="145" cy="130" r="9" fill="#e8a39a" opacity=".6"/>
        </svg>
    </div>
</section>

{{-- FILTER BAR --}}
<form id="catalog" method="GET" action="{{ route('store.index') }}"
      class="mt-10 stitch bg-white rounded-2xl p-4 grid md:grid-cols-5 gap-3">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search the rain…"
           class="md:col-span-2 border rounded-lg px-3 py-2 text-sm">
    <select name="category" class="border rounded-lg px-3 py-2 text-sm">
        <option value="">All categories</option>
        @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
        @endforeach
    </select>
    <select name="sort" class="border rounded-lg px-3 py-2 text-sm">
        <option value="">Newest</option>
        <option value="price_asc"  @selected(request('sort')=='price_asc')>Price: low → high</option>
        <option value="price_desc" @selected(request('sort')=='price_desc')>Price: high → low</option>
        <option value="name"       @selected(request('sort')=='name')>Name A–Z</option>
    </select>
    <button class="bg-[#14161c] text-white rounded-lg font-bold text-sm py-2">Find</button>
</form>

<p class="mt-4 text-sm text-slate-500">{{ $products->total() }} pieces found</p>

{{-- GRID --}}
<section class="mt-6 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @forelse($products as $p)
        <a href="{{ route('store.show', $p) }}" class="card block bg-white p-3 pb-4 rounded-md shadow-md relative">
            <span class="absolute -top-2 left-1/2 -translate-x-1/2 w-3 h-3 rounded-full bg-[#c4372f] shadow"></span>
            <div class="relative aspect-[3/4] overflow-hidden bg-[#dfe5ea]">
                <img src="{{ $p->image_url }}" alt="{{ $p->name }}" loading="lazy" class="w-full h-full object-cover">
                @if($p->stock === 0)
                    <span class="absolute inset-0 bg-[#14161c]/70 text-[#f3eee4] hand text-2xl flex items-center justify-center">gone with the rain</span>
                @elseif($p->stock <= 5)
                    <span class="absolute top-2 right-2 bg-[#c4372f] text-white text-[10px] font-bold px-2 py-1 rounded-full">only {{ $p->stock }} left</span>
                @endif
            </div>
            <p class="mt-3 text-[11px] uppercase tracking-widest text-[#7b93a8] font-bold">{{ $p->category->name }}</p>
            <h3 class="serif font-bold leading-snug">{{ $p->name }}</h3>
            <p class="mt-1 font-mono text-[#c4372f] font-bold">₱{{ number_format($p->price, 2) }}</p>
        </a>
    @empty
        <p class="col-span-full text-center hand text-3xl text-[#7b93a8] py-16">nothing here… just rain.</p>
    @endforelse
</section>

<div class="mt-10">{{ $products->links() }}</div>
@endsection
