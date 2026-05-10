<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'PaintPro'))</title>
    <meta name="description" content="@yield('meta_description', 'Discover premium paints and colour inspiration.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                fontFamily: { serif:['Cormorant Garamond','Georgia','serif'], sans:['DM Sans','system-ui','sans-serif'] },
                colors: {
                    brand: { 50:'#fdf8f3',100:'#f9ede0',200:'#f3d9be',300:'#e9be92',400:'#dc9a62',500:'#d17d40',600:'#c26534',700:'#a1502c',800:'#81412a',900:'#693726' },
                    ink:   { DEFAULT:'#1a1714', light:'#3d3830', muted:'#7a7168' },
                    cream: { DEFAULT:'#faf8f5', dark:'#f0ede8' },
                }
            }}
        }
    </script>
    <style>
        body { background:#faf8f5; color:#1a1714; }
        img  { transition: opacity 0.3s ease; }
        #navbar { transition: all 0.3s ease; }
        #navbar.scrolled { box-shadow: 0 4px 24px -4px rgba(26,23,20,0.12); }
        .nav-link { position:relative; }
        .nav-link::after { content:''; position:absolute; bottom:-2px; left:0; width:0; height:1px; background:#d17d40; transition:width 0.3s ease; }
        .nav-link:hover::after, .nav-link.active::after { width:100%; }
        .page-enter { animation: fadeUp 0.5s ease both; }
        @keyframes fadeUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
        .product-card { transition: transform 0.25s ease, box-shadow 0.25s ease; }
        .product-card:hover { transform:translateY(-4px); box-shadow:0 16px 48px -8px rgba(26,23,20,0.14); }
        .swatch { transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .swatch:hover { transform:scale(1.08); box-shadow:0 8px 24px rgba(0,0,0,0.18); }
    </style>
    @stack('styles')
</head>
<body class="font-sans antialiased">

<nav id="navbar" class="fixed top-0 inset-x-0 z-50 bg-cream/95 backdrop-blur-sm border-b border-ink/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-full bg-brand-600 flex items-center justify-center shrink-0 group-hover:bg-brand-700 transition-colors">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                </div>
                <div class="leading-none">
                    <span class="block font-serif text-xl font-semibold text-ink tracking-tight">PaintPro</span>
                    <span class="block text-[10px] tracking-[0.2em] text-ink-muted uppercase">Premium Colours</span>
                </div>
            </a>
            <div class="hidden lg:flex items-center gap-8">
                <a href="{{ route('home') }}"            class="nav-link text-sm font-medium text-ink-light hover:text-brand-600 transition-colors {{ request()->routeIs('home') ? 'active text-brand-600':'' }}">Home</a>
                <a href="{{ route('products.index') }}"  class="nav-link text-sm font-medium text-ink-light hover:text-brand-600 transition-colors {{ request()->routeIs('products*') ? 'active text-brand-600':'' }}">Products</a>
                <a href="{{ route('gallery.index') }}"   class="nav-link text-sm font-medium text-ink-light hover:text-brand-600 transition-colors {{ request()->routeIs('gallery*') ? 'active text-brand-600':'' }}">Inspiration</a>
                <a href="{{ route('about') }}"           class="nav-link text-sm font-medium text-ink-light hover:text-brand-600 transition-colors {{ request()->routeIs('about') ? 'active text-brand-600':'' }}">About</a>
                <a href="{{ route('contact.index') }}"   class="nav-link text-sm font-medium text-ink-light hover:text-brand-600 transition-colors {{ request()->routeIs('contact*') ? 'active text-brand-600':'' }}">Contact</a>
            </div>
            <div class="hidden lg:flex items-center gap-4">
                @auth
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700 transition-colors">Admin Panel</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">@csrf
                        <button type="submit" class="text-sm font-medium text-ink-muted hover:text-ink transition-colors">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-ink-muted hover:text-ink transition-colors">Login</a>
                @endauth
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-5 py-2.5 rounded-full transition-colors">Explore Colours</a>
            </div>
            <button id="mobile-menu-btn" class="lg:hidden p-2 rounded-lg text-ink-light hover:bg-cream-dark transition-colors">
                <svg class="w-5 h-5" id="menu-icon-open" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg class="w-5 h-5 hidden" id="menu-icon-close" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>
    <div id="mobile-menu" class="hidden lg:hidden border-t border-ink/5 bg-cream">
        <div class="px-4 py-4 space-y-1">
            <a href="{{ route('home') }}"           class="block px-3 py-2 rounded-lg text-sm font-medium text-ink-light hover:bg-cream-dark hover:text-brand-600 transition-colors">Home</a>
            <a href="{{ route('products.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-ink-light hover:bg-cream-dark hover:text-brand-600 transition-colors">Products</a>
            <a href="{{ route('gallery.index') }}"  class="block px-3 py-2 rounded-lg text-sm font-medium text-ink-light hover:bg-cream-dark hover:text-brand-600 transition-colors">Inspiration</a>
            <a href="{{ route('about') }}"          class="block px-3 py-2 rounded-lg text-sm font-medium text-ink-light hover:bg-cream-dark hover:text-brand-600 transition-colors">About</a>
            <a href="{{ route('contact.index') }}"  class="block px-3 py-2 rounded-lg text-sm font-medium text-ink-light hover:bg-cream-dark hover:text-brand-600 transition-colors">Contact</a>
            <div class="pt-3 border-t border-ink/5">
                <a href="{{ route('products.index') }}" class="block text-center bg-brand-600 text-white text-sm font-medium px-5 py-2.5 rounded-full">Explore Colours</a>
            </div>
        </div>
    </div>
</nav>

<main class="pt-16 lg:pt-20 page-enter">
    @if(session('success'))
        <div id="flash-message" class="fixed top-24 right-4 z-40 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl shadow-lg text-sm transition-opacity duration-500 max-w-sm">
            <svg class="w-4 h-4 text-green-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @yield('content')
</main>

<footer class="bg-ink text-white mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-9 h-9 rounded-full bg-brand-600 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                    </div>
                    <span class="font-serif text-xl font-semibold">PaintPro</span>
                </div>
                <p class="text-sm text-white/60 leading-relaxed">Premium quality paints and expert colour guidance since 1995.</p>
            </div>
            <div>
                <h4 class="text-sm font-semibold tracking-widest uppercase text-brand-400 mb-5">Products</h4>
                <ul class="space-y-3 text-sm text-white/60">
                    <li><a href="{{ route('products.index') }}?finish=matte"  class="hover:text-white transition-colors">Matte Finish</a></li>
                    <li><a href="{{ route('products.index') }}?finish=gloss"  class="hover:text-white transition-colors">Gloss Finish</a></li>
                    <li><a href="{{ route('products.index') }}?finish=satin"  class="hover:text-white transition-colors">Satin Finish</a></li>
                    <li><a href="{{ route('products.index') }}"               class="hover:text-white transition-colors">All Products</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-sm font-semibold tracking-widest uppercase text-brand-400 mb-5">Inspiration</h4>
                <ul class="space-y-3 text-sm text-white/60">
                    <li><a href="{{ route('gallery.index') }}?room=living-room" class="hover:text-white transition-colors">Living Room</a></li>
                    <li><a href="{{ route('gallery.index') }}?room=bedroom"     class="hover:text-white transition-colors">Bedroom</a></li>
                    <li><a href="{{ route('gallery.index') }}?room=kitchen"     class="hover:text-white transition-colors">Kitchen</a></li>
                    <li><a href="{{ route('gallery.index') }}?room=exterior"    class="hover:text-white transition-colors">Exterior</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-sm font-semibold tracking-widest uppercase text-brand-400 mb-5">Company</h4>
                <ul class="space-y-3 text-sm text-white/60">
                    <li><a href="{{ route('about') }}"         class="hover:text-white transition-colors">About Us</a></li>
                    <li><a href="{{ route('contact.index') }}" class="hover:text-white transition-colors">Contact</a></li>
                    <li><a href="#"                            class="hover:text-white transition-colors">Privacy Policy</a></li>
                </ul>
            </div>
        </div>
        <div class="mt-12 pt-8 border-t border-white/10 flex flex-col sm:flex-row justify-between items-center gap-4 text-sm text-white/40">
            <p>&copy; {{ date('Y') }} PaintPro. All rights reserved.</p>
            <p>Crafted with care for beautiful spaces.</p>
        </div>
    </div>
</footer>

<script>
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => navbar.classList.toggle('scrolled', window.scrollY > 20));
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    const io = document.getElementById('menu-icon-open');
    const ic = document.getElementById('menu-icon-close');
    btn.addEventListener('click', () => {
        const open = !menu.classList.contains('hidden');
        menu.classList.toggle('hidden', open);
        io.classList.toggle('hidden', !open);
        ic.classList.toggle('hidden', open);
    });
    const flash = document.getElementById('flash-message');
    if (flash) { setTimeout(() => flash.style.opacity='0', 4000); setTimeout(() => flash.remove(), 4500); }
</script>
@stack('scripts')
</body>
</html>