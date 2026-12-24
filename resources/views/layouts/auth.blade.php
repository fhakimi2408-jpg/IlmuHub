<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MetaHub — @yield('title', 'Welcome')</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { background: #050914; }

        .gradient-orange-btn {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            box-shadow: 0 4px 14px rgba(234,88,12,0.4);
            transition: all 0.2s ease;
        }
        .gradient-orange-btn:hover {
            background: linear-gradient(135deg, #fb923c 0%, #ea580c 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 22px rgba(234,88,12,0.5);
        }

        /* Left decorative panel (desktop only) */
        .auth-left {
            display: none;
        }
        @media (min-width: 1024px) {
            .auth-left { display: flex; }
        }

        /* Background grid */
        .grid-bg {
            background-image:
                linear-gradient(rgba(100,116,139,0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(100,116,139,0.06) 1px, transparent 1px);
            background-size: 48px 48px;
        }

        /* Input focus ring */
        .field {
            width: 100%;
            padding: 11px 14px;
            background: rgba(30,41,59,0.7);
            border: 1px solid rgba(100,116,139,0.35);
            border-radius: 12px;
            color: #f1f5f9;
            font-size: 14px;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .field:focus {
            outline: none;
            border-color: #f97316;
            box-shadow: 0 0 0 3px rgba(249,115,22,0.15);
        }
        .field::placeholder { color: #475569; }

        .field-icon {
            position: relative;
        }
        .field-icon .field { padding-left: 40px; }
        .field-icon .icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #475569;
            font-size: 13px;
            pointer-events: none;
        }

        .label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #94a3b8;
            margin-bottom: 6px;
        }
    </style>
</head>
<body class="text-slate-100 font-sans antialiased selection:bg-orange-500 selection:text-white min-h-screen flex">

    {{-- ── Left decorative panel (desktop only) ── --}}
    <div class="auth-left w-[480px] shrink-0 relative flex-col items-center justify-center grid-bg overflow-hidden"
         style="background: #080d1a; border-right: 1px solid rgba(100,116,139,0.12);">

        <!-- Glows -->
        <div class="absolute top-1/4 -left-20 w-72 h-72 bg-orange-600/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-1/4 right-0 w-60 h-60 bg-sky-600/12 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 p-12 flex flex-col items-center text-center">
            <!-- Logo -->
            <a href="{{ route('welcome') }}" class="flex flex-col items-center mb-6 group">
                <div class="w-20 h-20 rounded-3xl bg-gradient-to-tr from-slate-900 via-slate-800 to-slate-900 border border-slate-700/80 p-2.5 flex items-center justify-center shadow-2xl shadow-orange-500/20 group-hover:scale-105 group-hover:border-orange-500/40 transition duration-300 mb-4">
                    <img src="{{ asset('images/logo-icon.png') }}" alt="MetaHub Logo" class="w-full h-full object-contain">
                </div>
                <h1 class="text-3xl font-extrabold tracking-tight">
                    <span class="text-sky-400">META</span><span class="text-orange-500">Hub</span>
                </h1>
            </a>
            <p class="text-slate-400 text-sm mb-10 leading-relaxed">Faculty of Computing & Meta-Technology (META)</p>

            <!-- Feature list -->
            <div class="space-y-5 text-left w-full max-w-xs">
                @foreach([
                    ['fa-magnifying-glass', 'bg-sky-500/15 border-sky-500/25 text-sky-400', 'Smart Search', 'Find notes by course code or keyword'],
                    ['fa-cloud-arrow-up', 'bg-orange-500/15 border-orange-500/25 text-orange-400', 'Upload & Share', 'Share your notes with the community'],
                    ['fa-comments', 'bg-emerald-500/15 border-emerald-500/25 text-emerald-400', 'Peer Chatbox', 'Connect and discuss with classmates'],
                    ['fa-star', 'bg-amber-500/15 border-amber-500/25 text-amber-400', 'Rate & Review', 'Help peers find the best materials'],
                ] as [$icon, $badgeClass, $title, $desc])
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl border flex items-center justify-center shrink-0 {{ $badgeClass }}">
                            <i class="fa-solid {{ $icon }} text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-white">{{ $title }}</p>
                            <p class="text-xs text-slate-400">{{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ── Right: Form Panel ── --}}
    <div class="flex-1 flex flex-col items-center justify-center min-h-screen px-6 py-10 relative overflow-hidden"
         style="background: linear-gradient(160deg, #080d1a 0%, #0b0f19 60%, #0c1324 100%);">

        <!-- Mobile logo (shown only on mobile) -->
        <div class="lg:hidden mb-8 text-center">
            <a href="{{ route('welcome') }}" class="inline-flex flex-col items-center group">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-slate-900 via-slate-800 to-slate-900 border border-slate-700/80 p-2 flex items-center justify-center shadow-xl shadow-orange-500/10 mx-auto mb-2 group-hover:scale-105 transition">
                    <img src="{{ asset('images/logo-icon.png') }}" alt="MetaHub Logo" class="w-full h-full object-contain">
                </div>
                <h1 class="text-2xl font-extrabold">
                    <span class="text-sky-400">META</span><span class="text-orange-500">Hub</span>
                </h1>
            </a>
            <p class="text-xs text-slate-400 mt-1">UPSI META Academic Platform (FKMT)</p>
        </div>

        <!-- Flash/Error Messages -->
        @if(session('success'))
            <div class="w-full max-w-md mb-4 p-3.5 bg-emerald-950/80 border border-emerald-700/50 rounded-2xl text-emerald-200 text-sm flex items-center gap-2.5">
                <i class="fa-solid fa-circle-check text-emerald-400"></i>
                {{ session('success') }}
            </div>
        @endif
        @if(session('status'))
            <div class="w-full max-w-md mb-4 p-3.5 bg-sky-950/80 border border-sky-700/50 rounded-2xl text-sky-200 text-sm flex items-center gap-2.5">
                <i class="fa-solid fa-circle-info text-sky-400"></i>
                {{ session('status') }}
            </div>
        @endif
        @if(session('warning'))
            <div class="w-full max-w-md mb-4 p-3.5 bg-amber-950/80 border border-amber-700/50 rounded-2xl text-amber-200 text-sm flex items-center gap-2.5">
                <i class="fa-solid fa-triangle-exclamation text-amber-400"></i>
                {{ session('warning') }}
            </div>
        @endif
        @if($errors->any())
            <div class="w-full max-w-md mb-4 p-3.5 bg-rose-950/80 border border-rose-700/50 rounded-2xl text-rose-200 text-sm">
                <div class="flex items-center gap-2 font-semibold mb-1 text-rose-300">
                    <i class="fa-solid fa-circle-exclamation text-rose-400"></i>
                    Please fix the following:
                </div>
                <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-300/90 pl-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Card -->
        <div class="w-full max-w-md">
            @yield('content')
        </div>

        <!-- Back to landing -->
        <div class="mt-8">
            <a href="{{ route('welcome') }}" class="text-xs text-slate-500 hover:text-slate-300 transition flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to MetaHub
            </a>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
