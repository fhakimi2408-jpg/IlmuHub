@extends('layouts.app')

@section('title', 'Welcome to IlmuHub')

@section('content')
<div class="flex items-center justify-center min-h-[82vh] py-6 px-2">
    <div class="w-full max-w-sm bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800/80 rounded-3xl p-6 shadow-2xl relative overflow-hidden text-center">
        <!-- Orange Glow in background -->
        <div class="absolute -top-16 -left-16 w-48 h-48 bg-orange-600/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-16 -right-16 w-48 h-48 bg-sky-600/20 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Logo -->
        <div class="flex justify-center mb-5">
            <x-logo size="xl" :showText="false" />
        </div>

        <!-- App Name -->
        <div class="mb-4">
            <h1 class="text-3xl font-extrabold tracking-tight">
                <span class="text-sky-400">ILMU</span><span class="text-orange-500">HUB</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1 uppercase tracking-widest font-semibold">
                UPSI Academic Knowledge Platform
            </p>
        </div>

        <!-- Book illustration graphic card -->
        <div class="relative rounded-2xl overflow-hidden mb-6 border border-slate-800 bg-slate-800/40 p-4">
            <div class="h-32 rounded-xl bg-gradient-to-tr from-slate-900 via-orange-950/40 to-sky-950/40 flex items-center justify-center border border-slate-700/50">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-book-open-reader text-4xl text-orange-400 drop-shadow-md"></i>
                    <i class="fa-solid fa-graduation-cap text-3xl text-sky-400 drop-shadow-md"></i>
                    <i class="fa-solid fa-comments text-3xl text-amber-300 drop-shadow-md"></i>
                </div>
            </div>
            <p class="text-sm font-medium text-slate-300 mt-3 leading-snug">
                Welcome to <span class="text-orange-400 font-semibold">IlmuHub</span>
            </p>
            <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                A simple and reliable platform where students can access, share, and discuss learning materials.
            </p>
        </div>

        <!-- Buttons (SRS Diagram 3.3) -->
        <div class="space-y-3">
            <a href="{{ route('register') }}" class="w-full block py-3.5 px-4 text-center font-bold text-white rounded-xl gradient-orange-btn">
                Get Started
            </a>

            <a href="{{ route('login') }}" class="w-full block py-3 px-4 text-center font-semibold text-slate-300 hover:text-white bg-slate-800/70 hover:bg-slate-800 border border-slate-700/70 rounded-xl transition">
                I Already Have An Account
            </a>
        </div>

        <!-- Demo accounts quick access -->
        <div class="mt-6 pt-5 border-t border-slate-800/80 text-left">
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block mb-2">
                Quick Demo Sign In (1-Click):
            </span>
            <div class="grid grid-cols-3 gap-1.5 text-[11px]">
                <form action="{{ route('login') }}" method="POST" class="w-full">
                    @csrf
                    <input type="hidden" name="login" value="firdaus">
                    <input type="hidden" name="password" value="password123">
                    <button type="submit" class="w-full py-1.5 px-2 bg-amber-950/50 hover:bg-amber-900/60 border border-amber-800/50 rounded-lg text-amber-300 font-medium truncate">
                        Senior (Firdaus)
                    </button>
                </form>
                <form action="{{ route('login') }}" method="POST" class="w-full">
                    @csrf
                    <input type="hidden" name="login" value="nurin">
                    <input type="hidden" name="password" value="password123">
                    <button type="submit" class="w-full py-1.5 px-2 bg-sky-950/50 hover:bg-sky-900/60 border border-sky-800/50 rounded-lg text-sky-300 font-medium truncate">
                        Junior (Nurin)
                    </button>
                </form>
                <form action="{{ route('login') }}" method="POST" class="w-full">
                    @csrf
                    <input type="hidden" name="login" value="amirul">
                    <input type="hidden" name="password" value="password123">
                    <button type="submit" class="w-full py-1.5 px-2 bg-purple-950/50 hover:bg-purple-900/60 border border-purple-800/50 rounded-lg text-purple-300 font-medium truncate">
                        Alumni (Amirul)
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
