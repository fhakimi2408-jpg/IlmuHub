<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MetaHub') }} — @yield('title', 'Academic Repository')</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Theme Initialization Script (Avoids Flash of Wrong Theme) -->
    <script>
        (function() {
            const userTheme = @json(Auth::user()->theme ?? session('theme', 'dark'));
            const savedTheme = localStorage.getItem('metahub_theme') || userTheme || 'dark';
            if (savedTheme === 'light') {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
            } else if (savedTheme === 'system') {
                if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.classList.add('light');
                } else {
                    document.documentElement.classList.add('dark');
                    document.documentElement.classList.remove('light');
                }
            } else {
                document.documentElement.classList.add('dark');
                document.documentElement.classList.remove('light');
            }
        })();
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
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

        /* Light Theme Overrides */
        html.light {
            color-scheme: light;
        }
        html.dark {
            color-scheme: dark;
        }
        html.light body {
            background-color: #f1f5f9 !important; /* Soft slate-100 */
            color: #0f172a !important; /* Slate-900 high contrast */
        }
        html.light header {
            background-color: rgba(255, 255, 255, 0.95) !important;
            border-bottom-color: #cbd5e1 !important;
        }
        html.light header nav,
        html.light header .bg-slate-900\/90,
        html.light header #user-dropdown-menu {
            background-color: #ffffff !important;
            border-color: #cbd5e1 !important;
            color: #0f172a !important;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08) !important;
        }
        html.light header #user-dropdown-menu .border-slate-800 {
            border-color: #e2e8f0 !important;
        }
        html.light header #user-dropdown-menu p.text-white {
            color: #0f172a !important;
        }
        html.light header #user-dropdown-menu a {
            color: #334155 !important;
        }
        html.light header #user-dropdown-menu a:hover {
            background-color: #f8fafc !important;
            color: #0f172a !important;
        }
        html.light header nav a:not(.bg-orange-500) {
            color: #334155 !important;
        }
        html.light header nav a:not(.bg-orange-500):hover {
            background-color: #f1f5f9 !important;
            color: #0f172a !important;
        }
        html.light footer {
            background-color: #ffffff !important;
            border-top-color: #cbd5e1 !important;
            color: #475569 !important;
        }
        html.light .glass-card {
            background: #ffffff !important;
            border-color: #cbd5e1 !important;
            color: #0f172a !important;
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.06) !important;
        }

        /* Light Mode Container & Card Backgrounds */
        html.light .bg-slate-900,
        html.light [class*="bg-slate-900"],
        html.light [class*="bg-slate-950"],
        html.light [class*="from-slate-900"],
        html.light .from-slate-900,
        html.light .to-slate-900,
        html.light .to-slate-900\/95,
        html.light .bg-slate-950 {
            background-image: none !important;
            background-color: #ffffff !important;
            border-color: #e2e8f0 !important;
            box-shadow: 0 4px 15px -3px rgba(15, 23, 42, 0.05) !important;
        }

        /* Light Mode Hero Banner */
        html.light .from-slate-900.via-orange-950\/30.to-slate-900 {
            background-image: linear-gradient(135deg, #ffffff 0%, #fff7ed 50%, #ffffff 100%) !important;
            border-color: #fed7aa !important;
            box-shadow: 0 10px 30px -10px rgba(234, 88, 12, 0.1) !important;
        }

        /* Light Mode High-Contrast Typography */
        html.light h1,
        html.light h2,
        html.light h3,
        html.light h4,
        html.light h5,
        html.light h6,
        html.light .text-white:not(.gradient-orange-btn):not(.bg-orange-500):not(.bg-orange-600):not(.bg-sky-500):not(.bg-purple-500):not(.bg-emerald-500):not(.bg-rose-500):not(.bg-rose-600):not(.from-rose-600):not(.from-orange-500),
        html.light a.block h3,
        html.light a h3 {
            color: #0f172a !important; /* Bold deep slate text */
        }
        html.light .gradient-orange-btn,
        html.light .bg-orange-500,
        html.light .bg-orange-600,
        html.light .bg-sky-500,
        html.light .bg-purple-500,
        html.light .bg-emerald-500,
        html.light .bg-rose-500,
        html.light .bg-rose-600,
        html.light .from-rose-600,
        html.light .from-orange-500 {
            color: #ffffff !important;
        }
        html.light .hover\:bg-orange-500:hover {
            background-color: #f97316 !important;
            border-color: #f97316 !important;
            color: #ffffff !important;
        }
        html.light p,
        html.light .text-slate-400,
        html.light [class*="text-slate-400"],
        html.light [class*="text-slate-300"],
        html.light [class*="text-slate-200"],
        html.light .text-slate-300,
        html.light .text-slate-200,
        html.light .text-slate-100 {
            color: #334155 !important; /* Crisp dark charcoal */
        }
        html.light .text-slate-500,
        html.light [class*="text-slate-500"] {
            color: #64748b !important;
        }

        /* Material Card Course Badges in Light Mode */
        html.light .bg-orange-500\/10,
        html.light .bg-orange-500\/15 {
            background-color: #fff7ed !important;
            border-color: #fed7aa !important;
            color: #c2410c !important;
        }
        html.light .bg-emerald-500\/15 {
            background-color: #ecfdf5 !important;
            border-color: #a7f3d0 !important;
            color: #059669 !important;
        }

        /* Semantic Accent Colors in Light Mode */
        html.light .text-orange-400 {
            color: #ea580c !important;
        }
        html.light .text-emerald-400 {
            color: #059669 !important;
        }
        html.light .text-sky-400 {
            color: #0284c7 !important;
        }
        html.light .text-sky-300 {
            color: #0369a1 !important;
        }
        html.light .text-sky-200 {
            color: #0369a1 !important;
        }
        html.light .text-amber-400 {
            color: #d97706 !important;
        }

        /* Feedback & Evaluation Subsystem in Light Mode */
        html.light .from-slate-900.to-slate-950 {
            background-image: none !important;
            background-color: #ffffff !important;
            border-color: #e2e8f0 !important;
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.05) !important;
        }
        html.light .from-amber-950\/40.via-orange-950\/30.to-amber-950\/40 {
            background-image: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%) !important;
            border-color: #fed7aa !important;
        }
        html.light .bg-amber-400\/20 {
            background-color: #fef3c7 !important;
            border-color: #fcd34d !important;
            color: #b45309 !important;
        }
        html.light .text-amber-300 {
            color: #b45309 !important;
        }
        html.light .text-orange-300 {
            color: #c2410c !important;
        }
        html.light .text-purple-300 {
            color: #7e22ce !important;
        }
        html.light .bg-purple-950\/60 {
            background-color: #f3e8ff !important;
            border-color: #d8b4fe !important;
            color: #7e22ce !important;
        }
        html.light .border-orange-500\/20,
        html.light .border-orange-500\/30 {
            border-color: #fed7aa !important;
        }

        /* Modals in Light Mode */
        html.light #share-modal > div,
        html.light #review-modal > div,
        html.light #logout-confirm-modal > div {
            background-color: #ffffff !important;
            border-color: #e2e8f0 !important;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25) !important;
        }
        html.light #share-modal input,
        html.light #review-modal textarea {
            background-color: #f8fafc !important;
            border-color: #cbd5e1 !important;
            color: #0f172a !important;
        }
        html.light #share-modal input::placeholder,
        html.light #review-modal textarea::placeholder {
            color: #94a3b8 !important;
        }
        html.light .fa-star.text-slate-600 {
            color: #cbd5e1 !important;
        }

        /* Form Inputs & Selects in Light Mode */
        html.light input:not([type="radio"]):not([type="checkbox"]),
        html.light select,
        html.light textarea {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border-color: #cbd5e1 !important;
        }
        html.light input::placeholder,
        html.light textarea::placeholder {
            color: #94a3b8 !important;
        }
        html.light input:focus,
        html.light select:focus,
        html.light textarea:focus {
            border-color: #f97316 !important;
            outline: none;
        }

        /* Borders in Light Mode */
        html.light .border-slate-800,
        html.light .border-slate-800\/80,
        html.light .border-slate-800\/90,
        html.light .border-slate-700,
        html.light .border-slate-700\/80,
        html.light .border-slate-600 {
            border-color: #e2e8f0 !important;
        }

        /* Filter Chips, Tags, Badges in Light Mode */
        html.light .bg-slate-800,
        html.light .bg-slate-800\/90,
        html.light .bg-slate-800\/80,
        html.light .bg-slate-800\/60 {
            background-color: #f1f5f9 !important;
            color: #334155 !important;
            border-color: #cbd5e1 !important;
        }
        html.light .bg-slate-800\/40 {
            background-color: #f8fafc !important;
            border-color: #e2e8f0 !important;
        }
        html.light .bg-slate-800:hover,
        html.light .bg-slate-800\/90:hover,
        html.light .bg-slate-800\/80:hover,
        html.light .hover\:bg-slate-800:hover,
        html.light .hover\:bg-slate-800\/80:hover,
        html.light .hover\:bg-slate-800\/60:hover,
        html.light .hover\:bg-slate-700:hover {
            background-color: #e2e8f0 !important;
            color: #0f172a !important;
        }

        /* Translucent Dark Tinted Surfaces & Badges in Light Mode */
        html.light .bg-amber-950,
        html.light .bg-amber-950\/60,
        html.light .bg-amber-950\/80,
        html.light .bg-amber-900\/60 {
            background-color: #fffbeb !important;
            color: #b45309 !important;
            border-color: #fde68a !important;
        }
        html.light .bg-sky-950,
        html.light .bg-sky-950\/80,
        html.light .bg-sky-950\/60,
        html.light .bg-sky-900\/60 {
            background-color: #e0f2fe !important;
            color: #0369a1 !important;
            border-color: #bae6fd !important;
        }
        html.light .bg-sky-950\/40 {
            background-color: #f0f9ff !important;
            border-color: #bae6fd !important;
        }
        html.light .bg-orange-950\/80,
        html.light .bg-orange-950\/60 {
            background-color: #fff7ed !important;
            color: #c2410c !important;
            border-color: #fed7aa !important;
        }
        html.light .bg-emerald-950\/60,
        html.light .bg-emerald-950\/80 {
            background-color: #ecfdf5 !important;
            color: #059669 !important;
            border-color: #a7f3d0 !important;
        }
        html.light .bg-rose-950\/80,
        html.light .bg-rose-950\/60 {
            background-color: #fff1f2 !important;
            color: #be123c !important;
            border-color: #fecdd3 !important;
        }
        html.light .bg-rose-950\/80:hover,
        html.light .hover\:bg-rose-950\/40:hover {
            background-color: #ffe4e6 !important;
            color: #be123c !important;
        }
        html.light .bg-purple-950,
        html.light .bg-purple-900\/60 {
            background-color: #f3e8ff !important;
            color: #6b21a8 !important;
            border-color: #d8b4fe !important;
        }

        /* Mobile Bottom Nav in Light Mode */
        html.light nav.fixed.bottom-0 {
            background-color: rgba(255, 255, 255, 0.95) !important;
            border-top-color: #cbd5e1 !important;
        }
        html.light nav.fixed.bottom-0 a:not(.nav-glow-active) {
            color: #64748b !important;
        }
    </style>
</head>
<body class="bg-[#0b0f19] text-slate-100 min-h-screen flex flex-col font-sans antialiased selection:bg-orange-500 selection:text-white transition-colors duration-200">

    <!-- ═══ TOPBAR WITH MID-TOP NAVIGATION ═══ -->
    <header class="sticky top-0 z-40 bg-[#0f172a]/90 backdrop-blur-md border-b border-slate-800/80 px-4 py-3">
        <div class="max-w-6xl mx-auto flex items-center justify-between gap-4">
            
            <!-- Left: Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
                <x-logo size="sm" :showText="true" />
            </a>

            <!-- Mid Top: Centered Navigation Menu -->
            @auth
            <nav class="hidden md:flex items-center gap-1 bg-slate-900/90 p-1.5 rounded-2xl border border-slate-800/80 shadow-inner">
                <a href="{{ route('home') }}"
                   class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 {{ request()->routeIs('home') ? 'bg-orange-500 text-white shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                    <i class="fa-solid fa-house text-xs"></i>
                    <span>{{ __('app.nav_home') }}</span>
                </a>

                <a href="{{ route('materials.search') }}"
                   class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 {{ request()->routeIs('materials.search*') ? 'bg-orange-500 text-white shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    <span>{{ __('app.nav_explore') }}</span>
                </a>

                <a href="{{ route('materials.my-files') }}"
                   class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 {{ request()->routeIs('materials.my-files*') ? 'bg-orange-500 text-white shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                    <i class="fa-solid fa-folder-open text-xs"></i>
                    <span>{{ __('app.nav_my_files') }}</span>
                </a>

                <a href="{{ route('chat.index') }}"
                   class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 relative {{ request()->routeIs('chat.*') ? 'bg-orange-500 text-white shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                    <i class="fa-solid fa-comment-dots text-xs"></i>
                    <span>{{ __('app.nav_messages') }}</span>
                    @php
                        $unreadHeaderTotal = \App\Models\ChatMessage::where('receiver_id', Auth::id())->where('is_read', false)->count();
                    @endphp
                    @if($unreadHeaderTotal > 0)
                        <span class="bg-rose-500 text-white text-[10px] font-extrabold px-1.5 py-0.2 rounded-full min-w-[16px] text-center">
                            {{ $unreadHeaderTotal }}
                        </span>
                    @endif
                </a>
            </nav>
            @endauth

            <!-- Right Controls -->
            <div class="flex items-center gap-2.5 shrink-0">
                <!-- Language Switcher (EN / BM) -->
                <div class="flex items-center bg-slate-900/90 rounded-xl p-0.5 border border-slate-800 shadow-inner">
                    <form action="{{ route('locale.switch', 'en') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                                class="px-2 py-1 rounded-lg text-[11px] font-bold transition-all cursor-pointer {{ app()->getLocale() === 'en' ? 'bg-orange-500 text-white shadow-sm' : 'text-slate-400 hover:text-white' }}"
                                title="English">
                            EN
                        </button>
                    </form>
                    <form action="{{ route('locale.switch', 'ms') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                                class="px-2 py-1 rounded-lg text-[11px] font-bold transition-all cursor-pointer {{ app()->getLocale() === 'ms' ? 'bg-orange-500 text-white shadow-sm' : 'text-slate-400 hover:text-white' }}"
                                title="Bahasa Malaysia">
                            BM
                        </button>
                    </form>
                </div>

                <!-- Dark / Light Theme Quick Toggle Button -->
                <button type="button" id="theme-toggle-btn" onclick="toggleThemeQuick()"
                        class="p-2 rounded-xl bg-slate-900/90 hover:bg-slate-800 text-slate-300 hover:text-amber-400 border border-slate-800 transition cursor-pointer flex items-center justify-center text-xs"
                        title="Toggle Light / Dark Mode">
                    <i id="theme-toggle-icon" class="fa-solid fa-moon"></i>
                </button>

                @auth
                    <!-- Upload Button -->
                    <a href="{{ route('materials.my-files') }}"
                       class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-white gradient-orange-btn">
                        <i class="fa-solid fa-arrow-up-from-bracket text-[11px]"></i>
                        <span>{{ __('app.upload') }}</span>
                    </a>

                    <!-- Role Badge -->
                    <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                        {{ Auth::user()->isSenior() ? 'bg-amber-900/60 text-amber-300 border border-amber-700/50' : 
                          (Auth::user()->isAlumni() ? 'bg-purple-900/60 text-purple-300 border border-purple-700/50' : 
                          'bg-sky-900/60 text-sky-300 border border-sky-700/50') }}">
                        <i class="fa-solid fa-graduation-cap mr-1.5 text-[10px]"></i>
                        {{ ucfirst(Auth::user()->role) }}
                    </span>

                    <!-- User Menu Dropdown Trigger -->
                    <div class="relative" x-data="{ open: false }" id="user-menu-wrap">
                        <button type="button" onclick="document.getElementById('user-dropdown-menu').classList.toggle('hidden')" class="flex items-center gap-2 group cursor-pointer focus:outline-none">
                            <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="w-8 h-8 rounded-full ring-2 ring-orange-500/50 object-cover">
                            <i class="fa-solid fa-chevron-down text-slate-400 text-[10px] hidden sm:inline-block"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div id="user-dropdown-menu" class="hidden absolute right-0 mt-2 w-52 bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl py-2 z-50">
                            <div class="px-4 py-2 border-b border-slate-800">
                                <p class="text-xs font-bold text-white truncate">{{ Auth::user()->name }}</p>
                                <p class="text-[11px] text-slate-400 truncate">{{ Auth::user()->email }}</p>
                            </div>

                            <a href="{{ route('profile.show') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs text-slate-300 hover:text-white hover:bg-slate-800 transition">
                                <i class="fa-solid fa-user text-slate-400 w-4"></i>
                                <span>{{ __('app.my_profile') }}</span>
                            </a>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs text-slate-300 hover:text-white hover:bg-slate-800 transition">
                                <i class="fa-solid fa-gear text-slate-400 w-4"></i>
                                <span>{{ __('app.settings') }}</span>
                            </a>
                            <a href="{{ route('materials.my-files') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs text-slate-300 hover:text-white hover:bg-slate-800 transition">
                                <i class="fa-solid fa-folder text-slate-400 w-4"></i>
                                <span>{{ __('app.my_uploads') }}</span>
                            </a>

                            <div class="border-t border-slate-800 my-1"></div>

                            <button type="button" onclick="openLogoutModal()" class="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs text-rose-400 hover:text-rose-300 hover:bg-rose-950/40 rounded-lg transition cursor-pointer">
                                <i class="fa-solid fa-arrow-right-from-bracket w-4"></i>
                                <span>{{ __('app.sign_out') }}</span>
                            </button>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-300 hover:text-white px-3 py-1.5 rounded-lg border border-slate-700 hover:border-slate-500 transition">
                        {{ __('app.sign_in') }}
                    </a>
                    <a href="{{ route('register') }}" class="text-xs font-semibold text-white px-3 py-1.5 rounded-lg gradient-orange-btn">
                        {{ __('app.get_started') }}
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Flash Messages Container -->
    <div class="max-w-6xl mx-auto w-full px-4 pt-3">
        @if(session('success'))
            <div class="mb-3 p-3.5 bg-emerald-950/80 border border-emerald-600/50 rounded-xl text-emerald-200 text-sm flex items-center justify-between shadow-lg">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-check text-emerald-400 text-base"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-emerald-200 cursor-pointer">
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
                <button type="button" onclick="this.parentElement.remove()" class="text-amber-400 hover:text-amber-200 cursor-pointer">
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
    <main class="flex-1 w-full max-w-6xl mx-auto px-4 pb-24 md:pb-12 pt-2">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800/80 bg-slate-950/60 py-6 text-center text-xs text-slate-500">
        <div class="max-w-6xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="text-sky-400 font-bold">META</span><span class="text-orange-500 font-black">HUB</span>
                <span>• Faculty of Computing and Meta-Technology (FKMT)</span>
            </div>
            <div class="flex items-center gap-4 text-[11px] text-slate-400">
                <a href="{{ route('materials.search') }}" class="hover:text-slate-200 transition">{{ __('app.explore_notes') }}</a>
                <a href="{{ route('chat.index') }}" class="hover:text-slate-200 transition">{{ __('app.peer_mentorship') }}</a>
                <a href="{{ route('profile.show') }}" class="hover:text-slate-200 transition">{{ __('app.my_profile') }}</a>
            </div>
        </div>
    </footer>

    <!-- Mobile Bottom Navigation Bar -->
    @auth
    <nav class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-[#0f172a]/95 backdrop-blur-lg border-t border-slate-800/80 py-2">
        <div class="max-w-md mx-auto grid grid-cols-5 text-center px-2">
            <!-- Home -->
            <a href="{{ route('home') }}" class="flex flex-col items-center justify-center py-1 group {{ request()->routeIs('home') ? 'nav-glow-active' : 'text-slate-400 hover:text-slate-200' }}">
                <i class="fa-solid fa-house text-lg mb-1 group-hover:scale-110 transition-transform"></i>
                <span class="text-[11px] font-medium tracking-tight">{{ __('app.nav_home') }}</span>
            </a>

            <!-- Search -->
            <a href="{{ route('materials.search') }}" class="flex flex-col items-center justify-center py-1 group {{ request()->routeIs('materials.search*') ? 'nav-glow-active' : 'text-slate-400 hover:text-slate-200' }}">
                <i class="fa-solid fa-magnifying-glass text-lg mb-1 group-hover:scale-110 transition-transform"></i>
                <span class="text-[11px] font-medium tracking-tight">{{ __('app.nav_search') }}</span>
            </a>

            <!-- MyFiles -->
            <a href="{{ route('materials.my-files') }}" class="flex flex-col items-center justify-center py-1 group {{ request()->routeIs('materials.my-files*') ? 'nav-glow-active' : 'text-slate-400 hover:text-slate-200' }}">
                <i class="fa-solid fa-folder-open text-lg mb-1 group-hover:scale-110 transition-transform"></i>
                <span class="text-[11px] font-medium tracking-tight">{{ __('app.nav_myfiles') }}</span>
            </a>

            <!-- Inbox / Chatbox -->
            <a href="{{ route('chat.index') }}" class="flex flex-col items-center justify-center py-1 group relative {{ request()->routeIs('chat.*') ? 'nav-glow-active' : 'text-slate-400 hover:text-slate-200' }}">
                <div class="relative">
                    <i class="fa-solid fa-comment-dots text-lg mb-1 group-hover:scale-110 transition-transform"></i>
                    @php
                        $unreadMobile = \App\Models\ChatMessage::where('receiver_id', Auth::id())->where('is_read', false)->count();
                    @endphp
                    @if($unreadMobile > 0)
                        <span class="absolute -top-1 -right-2.5 bg-orange-600 text-white text-[10px] font-bold px-1.5 py-0.2 rounded-full min-w-[16px] text-center leading-4 animate-pulse">
                            {{ $unreadMobile }}
                        </span>
                    @endif
                </div>
                <span class="text-[11px] font-medium tracking-tight">{{ __('app.nav_inbox') }}</span>
            </a>

            <!-- Profile -->
            <a href="{{ route('profile.show') }}" class="flex flex-col items-center justify-center py-1 group {{ request()->routeIs('profile.*') ? 'nav-glow-active' : 'text-slate-400 hover:text-slate-200' }}">
                <i class="fa-solid fa-user text-lg mb-1 group-hover:scale-110 transition-transform"></i>
                <span class="text-[11px] font-medium tracking-tight">{{ __('app.nav_profile') }}</span>
            </a>
        </div>
    </nav>
    @endauth

    @auth
    <!-- ═══ LOGOUT CONFIRMATION POPUP MODAL ═══ -->
    <div id="logout-confirm-modal" class="fixed inset-0 z-50 bg-black/75 backdrop-blur-sm hidden flex items-center justify-center p-4">
        <div class="w-full max-w-sm bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-2xl relative text-center animate-fade-in"
             onclick="event.stopPropagation()">
            <!-- Icon -->
            <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-rose-500/15 border border-rose-500/30 flex items-center justify-center text-rose-400 text-2xl shadow-inner">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
            </div>

            <!-- Title & Description -->
            <h3 class="text-base font-extrabold text-white mb-1.5 tracking-tight">
                {{ __('app.sign_out_confirm_title') }}
            </h3>
            <p class="text-xs text-slate-400 leading-relaxed mb-6 font-light">
                {{ __('app.sign_out_confirm_desc') }}
            </p>

            <!-- Action Buttons -->
            <div class="flex items-center gap-3">
                <button type="button" onclick="closeLogoutModal()"
                        class="flex-1 py-2.5 px-4 rounded-xl text-xs font-bold text-slate-300 hover:text-white bg-slate-800 hover:bg-slate-700 border border-slate-700 transition cursor-pointer">
                    {{ __('app.cancel') }}
                </button>
                <form action="{{ route('logout') }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-rose-600 to-rose-700 hover:from-rose-500 hover:to-rose-600 shadow-lg shadow-rose-900/30 transition cursor-pointer">
                        {{ __('app.sign_out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endauth

    <script>
        function openLogoutModal() {
            const menu = document.getElementById('user-dropdown-menu');
            if (menu) menu.classList.add('hidden');
            const modal = document.getElementById('logout-confirm-modal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeLogoutModal() {
            const modal = document.getElementById('logout-confirm-modal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        // Close modal when pressing Escape or clicking backdrop
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeLogoutModal();
        });
        document.addEventListener('click', function(e) {
            const modal = document.getElementById('logout-confirm-modal');
            if (modal && e.target === modal) closeLogoutModal();
        });

        // Update theme toggle icon based on active theme
        function updateThemeIcon() {
            const icon = document.getElementById('theme-toggle-icon');
            if (!icon) return;
            const isDark = document.documentElement.classList.contains('dark');
            icon.className = isDark ? 'fa-solid fa-moon text-amber-400' : 'fa-solid fa-sun text-amber-500';
        }

        // Quick toggle theme handler
        function toggleThemeQuick() {
            const isDark = document.documentElement.classList.contains('dark');
            const newTheme = isDark ? 'light' : 'dark';

            if (newTheme === 'dark') {
                document.documentElement.classList.add('dark');
                document.documentElement.classList.remove('light');
            } else {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
            }

            localStorage.setItem('metahub_theme', newTheme);
            updateThemeIcon();

            // If user is authenticated, persist to backend profile
            @auth
            fetch('{{ route('profile.theme') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ theme: newTheme })
            }).catch(() => {});
            @endauth
        }

        document.addEventListener('DOMContentLoaded', updateThemeIcon);

        // Close dropdown when clicked outside
        document.addEventListener('click', function(e) {
            const wrap = document.getElementById('user-menu-wrap');
            const menu = document.getElementById('user-dropdown-menu');
            if (wrap && menu && !wrap.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
