@extends('layouts.app')

@section('title', 'Sign In')

@section('content')
<div class="flex items-center justify-center min-h-[82vh] py-6 px-2">
    <div class="w-full max-w-sm bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800/80 rounded-3xl p-6 shadow-2xl relative overflow-hidden">
        <!-- Glow -->
        <div class="absolute -top-12 -left-12 w-40 h-40 bg-orange-600/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="text-center mb-6">
            <h2 class="text-3xl font-extrabold text-white tracking-tight">Hello there</h2>
            <p class="text-xs text-slate-400 mt-1.5">
                Please enter your username and password to sign in
            </p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Username or Email -->
            <div>
                <label for="login" class="block text-xs font-medium text-slate-300 mb-1">Username or Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                        <i class="fa-solid fa-user text-xs"></i>
                    </span>
                    <input type="text" id="login" name="login" value="{{ old('login') }}" required autofocus
                        placeholder="Enter username or email"
                        class="w-full pl-9 pr-3.5 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition">
                </div>
            </div>

            <!-- Password -->
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="password" class="text-xs font-medium text-slate-300">Password</label>
                    <a href="{{ route('password.request') }}" class="text-[11px] text-orange-400 hover:text-orange-300">
                        Forgot Password?
                    </a>
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                        <i class="fa-solid fa-lock text-xs"></i>
                    </span>
                    <input type="password" id="password" name="password" required
                        placeholder="Enter password"
                        class="w-full pl-9 pr-3.5 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition">
                </div>
            </div>

            <!-- Remember me (SRS Diagram 3.6) -->
            <div class="flex items-center pt-1">
                <label class="flex items-center gap-2 cursor-pointer text-xs text-slate-300">
                    <input type="checkbox" name="remember" value="1" checked
                        class="rounded bg-slate-800 border-slate-700 text-orange-500 focus:ring-orange-500">
                    <span>Remember me</span>
                </label>
            </div>

            <!-- Sign In button (SRS Font Fredoka, Background #ea5d06) -->
            <button type="submit" class="w-full py-3 px-4 font-bold text-white rounded-xl gradient-orange-btn">
                Sign In
            </button>
        </form>

        <div class="text-center mt-6 pt-4 border-t border-slate-800/80">
            <p class="text-xs text-slate-400">
                Don't have an account? 
                <a href="{{ route('register') }}" class="text-orange-400 hover:text-orange-300 font-semibold underline ml-1">
                    Create an Account
                </a>
            </p>
        </div>

        <!-- Quick 1-click accounts for testing -->
        <div class="mt-5 pt-4 border-t border-slate-800/50">
            <span class="text-[10px] uppercase font-bold tracking-wider text-slate-500 block mb-2 text-center">
                Demo Quick Fill:
            </span>
            <div class="flex justify-center gap-2 text-xs">
                <button type="button" onclick="document.getElementById('login').value='firdaus'; document.getElementById('password').value='password123';"
                    class="px-2.5 py-1 bg-slate-800 hover:bg-slate-700 text-amber-400 rounded-lg border border-slate-700 text-[11px]">
                    Senior
                </button>
                <button type="button" onclick="document.getElementById('login').value='nurin'; document.getElementById('password').value='password123';"
                    class="px-2.5 py-1 bg-slate-800 hover:bg-slate-700 text-sky-400 rounded-lg border border-slate-700 text-[11px]">
                    Junior
                </button>
                <button type="button" onclick="document.getElementById('login').value='amirul'; document.getElementById('password').value='password123';"
                    class="px-2.5 py-1 bg-slate-800 hover:bg-slate-700 text-purple-400 rounded-lg border border-slate-700 text-[11px]">
                    Alumni
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
