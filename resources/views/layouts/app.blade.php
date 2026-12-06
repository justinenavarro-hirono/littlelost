<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Little Lost Club') — clothes for quiet feelings</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;700&family=DM+Sans:wght@400;500;700&family=Fraunces:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        :root { --ink:#14161c; --rain:#7b93a8; --mist:#dfe5ea; --paper:#f3eee4; --stitch:#c4372f; }
        body { font-family:'DM Sans',sans-serif; background:var(--paper); color:var(--ink); }
        .serif { font-family:'Fraunces',serif; }
        .hand  { font-family:'Caveat',cursive; }
        .stitch { border:2px dashed var(--stitch); }
        .rain { position:fixed; inset:0; pointer-events:none; z-index:0; opacity:.25;
                background-image:linear-gradient(to bottom, transparent, var(--rain));
                background-size:2px 70px; background-repeat:repeat;
                animation:fall 1s linear infinite; }
        @keyframes fall { to { background-position:-25px 70px; } }
        .card { transition:transform .25s ease, box-shadow .25s ease; }
        .card:nth-child(odd)  { transform:rotate(-1.2deg); }
        .card:nth-child(even) { transform:rotate(1deg); }
        .card:hover { transform:rotate(0) translateY(-8px); box-shadow:0 18px 30px -12px rgba(20,22,28,.35); }
        .tear { animation:drip 3s ease-in infinite; }
        @keyframes drip { 0%,60%{transform:translateY(0);opacity:1} 100%{transform:translateY(22px);opacity:0} }
        main, header, footer { position:relative; z-index:1; }
    </style>
</head>
<body class="min-h-screen">
    <div class="rain"></div>

    <header class="bg-[#14161c] text-[#f3eee4]">
        <div class="max-w-6xl mx-auto px-5 py-4 flex items-center justify-between">
            <a href="{{ route('store.index') }}" class="serif text-2xl font-bold tracking-tight">
                Little Lost <span class="text-[#c4372f]">Club</span>
            </a>
            <nav class="flex gap-6 text-sm font-medium">
                <a href="{{ route('store.index') }}" class="hover:text-[#7b93a8]">Shop</a>
                <a href="{{ route('products.index') }}" class="hover:text-[#7b93a8]">Backroom (Admin)</a>
            </nav>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-5 py-8">
        @if(session('success'))
            <div class="mb-6 p-3 stitch bg-white text-sm font-bold">✓ {{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-6 p-3 stitch bg-white text-sm text-[#c4372f]">
                <ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="bg-[#14161c] text-[#7b93a8] text-center text-xs py-8 mt-16">
        <p class="hand text-xl text-[#f3eee4]">it's okay to feel a little blue.</p>
        <p class="mt-2">© {{ date('Y') }} Little Lost Club · a fan-inspired student project</p>
    </footer>
</body>
</html>
