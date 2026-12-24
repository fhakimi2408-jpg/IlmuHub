@extends('layouts.auth')

@section('title', 'Sign In')

@section('content')
{{-- Heading --}}
<div class="mb-8">
    <h2 class="text-3xl font-extrabold text-white tracking-tight">Welcome back</h2>
    <p class="text-slate-400 text-sm mt-1.5">Sign in to your MetaHub account</p>
</div>

{{-- Form --}}
<form action="{{ route('login') }}" method="POST" class="space-y-5">
    @csrf

    {{-- Username or Email --}}
    <div>
        <label for="login" class="label">Username or Email</label>
        <div class="field-icon">
            <i class="fa-solid fa-user icon"></i>
            <input type="text" id="login" name="login" value="{{ old('login') }}" required autofocus
                   placeholder="Enter your username or email"
                   class="field">
        </div>
    </div>

    {{-- Password --}}
    <div>
        <div class="flex items-center justify-between mb-1.5">
            <label for="password" class="label" style="margin-bottom:0;">Password</label>
            <a href="{{ route('password.request') }}"
               class="text-xs text-orange-400 hover:text-orange-300 font-semibold transition">
                Forgot password?
            </a>
        </div>
        <div class="field-icon">
            <i class="fa-solid fa-lock icon"></i>
            <input type="password" id="password" name="password" required
                   placeholder="••••••••"
                   class="field">
        </div>
    </div>

    {{-- Remember me --}}
    <label class="flex items-center gap-2.5 cursor-pointer text-sm text-slate-300 select-none">
        <input type="checkbox" name="remember" value="1" checked
               class="rounded bg-slate-800 border-slate-600 text-orange-500 focus:ring-orange-500 focus:ring-offset-slate-900">
        <span>Remember me</span>
    </label>

    {{-- Submit --}}
    <button type="submit"
            class="w-full py-3.5 px-4 font-bold text-white text-sm rounded-2xl gradient-orange-btn">
        <i class="fa-solid fa-arrow-right-to-bracket mr-2"></i>Sign In
    </button>
</form>

{{-- Divider --}}
<div class="my-6 flex items-center gap-3">
    <div class="flex-1 h-px bg-slate-800"></div>
    <span class="text-xs text-slate-500 font-medium">or try a demo</span>
    <div class="flex-1 h-px bg-slate-800"></div>
</div>

{{-- Demo accounts --}}
<div class="grid grid-cols-3 gap-2">
    <form action="{{ route('demo.login') }}" method="POST">
        @csrf
        <input type="hidden" name="role" value="senior">
        <button type="submit"
                class="w-full py-2.5 text-xs font-semibold rounded-xl bg-amber-950/60 hover:bg-amber-900/70 border border-amber-800/50 text-amber-300 transition cursor-pointer">
            <i class="fa-solid fa-crown mb-0.5 block text-sm"></i>Senior
        </button>
    </form>
    <form action="{{ route('demo.login') }}" method="POST">
        @csrf
        <input type="hidden" name="role" value="junior">
        <button type="submit"
                class="w-full py-2.5 text-xs font-semibold rounded-xl bg-sky-950/60 hover:bg-sky-900/70 border border-sky-800/50 text-sky-300 transition cursor-pointer">
            <i class="fa-solid fa-user-graduate mb-0.5 block text-sm"></i>Junior
        </button>
    </form>
    <form action="{{ route('demo.login') }}" method="POST">
        @csrf
        <input type="hidden" name="role" value="alumni">
        <button type="submit"
                class="w-full py-2.5 text-xs font-semibold rounded-xl bg-purple-950/60 hover:bg-purple-900/70 border border-purple-800/50 text-purple-300 transition cursor-pointer">
            <i class="fa-solid fa-user-tie mb-0.5 block text-sm"></i>Alumni
        </button>
    </form>
</div>

{{-- Register link --}}
<p class="text-center text-sm text-slate-400 mt-8">
    Don't have an account?
    <a href="{{ route('register') }}" class="text-orange-400 hover:text-orange-300 font-semibold ml-1 transition">
        Create one →
    </a>
</p>
@endsection
