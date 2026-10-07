<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'IlmuHub') }} - @yield('title', 'Academic Repository')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Heroicons / Lucide Icons via CDN for lightweight SVG icon styling -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .gradient-orange-btn {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            box-shadow: 0 4px 14px 0 rgba(234, 88, 12, 0.35);
            transition: all 0.2s ease-in-out;
        }
        .gradient-orange-btn:hover {
            background: linear-gradient(135deg, #fb923c 0%, #ea580c 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px 0 rgba(234, 88, 12, 0.45);
        }
        .nav-glow-active {
            color: #f97316;
            text-shadow: 0 0 10px rgba(249, 115, 22, 0.6);
        }
    </style>
</head>
<body class="bg-[#0b0f19] text-slate-100 min-h-screen flex flex-col font-sans antialiased selection:bg-orange-500 selection:text-white">

    <!-- Top Navigation Bar -->
    <header class="sticky top-0 z-40 bg-[#0f172a]/90 backdrop-blur-md border-b border-slate-800/80 px-4 py-3">
        <div class="max-w-4xl mx-auto flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <x-logo size="sm" :showText="true" />
            </a>

            <!-- Right Controls -->
            <div class="flex items-center gap-3">
                @auth
                    <!-- Role Badge -->
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                        {{ Auth::user()->isSenior() ? 'bg-amber-900/60 text-amber-300 border border-amber-700/50' : 
                          (Auth::user()->isAlumni() ? 'bg-purple-900/60 text-purple-300 border border-purple-700/50' : 
                          'bg-sky-900/60 text-sky-300 border border-sky-700/50') }}">
                        <i class="fa-solid fa-graduation-cap mr-1.5 text-[10px]"></i>
                        {{ ucfirst(Auth::user()->role) }}
                    </span>

                    <a href="{{ route('profile.show') }}" class="flex items-center gap-2 group">
                        <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="w-8 h-8 rounded-full ring-2 ring-orange-500/50 object-cover">
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-300 hover:text-white px-3 py-1.5 rounded-lg border border-slate-700 hover:border-slate-500 transition">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="text-xs font-semibold text-white px-3 py-1.5 rounded-lg gradient-orange-btn">
                        Get Started
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    <div class="max-w-4xl mx-auto w-full px-4 pt-3">
        @if(session('success'))
            <div class="mb-3 p-3.5 bg-emerald-950/80 border border-emerald-600/50 rounded-xl text-emerald-200 text-sm flex items-center justify-between shadow-lg">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-check text-emerald-400 text-base"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-emerald-200">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if(session('warning'))
            <div class="mb-3 p-3.5 bg-amber-950/80 border border-amber-600/50 rounded-xl text-amber-200 text-sm flex items-center justify-between shadow-lg">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-triangle-exclamation text-amber-400 text-base"></i>
                    <span>{{ session('warning') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-amber-400 hover:text-amber-200">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-3 p-3.5 bg-rose-950/80 border border-rose-600/50 rounded-xl text-rose-200 text-sm shadow-lg">
                <div class="flex items-center gap-2.5 mb-1 font-semibold text-rose-300">
                    <i class="fa-solid fa-circle-exclamation text-rose-400"></i>
                    <span>Please fix the following issues:</span>
                </div>
                <ul class="list-disc list-inside space-y-0.5 text-xs text-rose-300/90 pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Main Content Container -->
    <main class="flex-1 w-full max-w-4xl mx-auto px-4 pb-24 pt-2">
        @yield('content')
    </main>

    <!-- Bottom Navigation Bar (Matching Diagram 3.8 / 3.1.4 / 3.4.2) -->
    @auth
    <nav class="fixed bottom-0 left-0 right-0 z-40 bg-[#0f172a]/95 backdrop-blur-lg border-t border-slate-800/80 py-2">
        <div class="max-w-md mx-auto grid grid-cols-5 text-center px-2">
            <!-- Home -->
            <a href="{{ route('home') }}" class="flex flex-col items-center justify-center py-1 group {{ request()->routeIs('home') ? 'nav-glow-active' : 'text-slate-400 hover:text-slate-200' }}">
                <i class="fa-solid fa-house text-lg mb-1 group-hover:scale-110 transition-transform"></i>
                <span class="text-[11px] font-medium tracking-tight">Home</span>
            </a>

            <!-- Search -->
            <a href="{{ route('materials.search') }}" class="flex flex-col items-center justify-center py-1 group {{ request()->routeIs('materials.search*') ? 'nav-glow-active' : 'text-slate-400 hover:text-slate-200' }}">
                <i class="fa-solid fa-magnifying-glass text-lg mb-1 group-hover:scale-110 transition-transform"></i>
                <span class="text-[11px] font-medium tracking-tight">Search</span>
            </a>

            <!-- MyFiles -->
            <a href="{{ route('materials.my-files') }}" class="flex flex-col items-center justify-center py-1 group {{ request()->routeIs('materials.my-files*') ? 'nav-glow-active' : 'text-slate-400 hover:text-slate-200' }}">
                <i class="fa-solid fa-folder-open text-lg mb-1 group-hover:scale-110 transition-transform"></i>
                <span class="text-[11px] font-medium tracking-tight">MyFiles</span>
            </a>

            <!-- Inbox / Chatbox -->
            <a href="{{ route('chat.index') }}" class="flex flex-col items-center justify-center py-1 group relative {{ request()->routeIs('chat.*') ? 'nav-glow-active' : 'text-slate-400 hover:text-slate-200' }}">
                <div class="relative">
                    <i class="fa-solid fa-comment-dots text-lg mb-1 group-hover:scale-110 transition-transform"></i>
                    @php
                        $unreadTotal = \App\Models\ChatMessage::where('receiver_id', Auth::id())->where('is_read', false)->count();
                    @endphp
                    @if($unreadTotal > 0)
                        <span class="absolute -top-1 -right-2.5 bg-orange-600 text-white text-[10px] font-bold px-1.5 py-0.2 rounded-full min-w-[16px] text-center leading-4 animate-pulse">
                            {{ $unreadTotal }}
                        </span>
                    @endif
                </div>
                <span class="text-[11px] font-medium tracking-tight">Inbox</span>
            </a>

            <!-- Profile -->
            <a href="{{ route('profile.show') }}" class="flex flex-col items-center justify-center py-1 group {{ request()->routeIs('profile.*') ? 'nav-glow-active' : 'text-slate-400 hover:text-slate-200' }}">
                <i class="fa-solid fa-user text-lg mb-1 group-hover:scale-110 transition-transform"></i>
                <span class="text-[11px] font-medium tracking-tight">Profile</span>
            </a>
        </div>
    </nav>
    @endauth

    @stack('scripts')
</body>
</html>
