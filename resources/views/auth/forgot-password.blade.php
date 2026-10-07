@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
<div class="flex items-center justify-center min-h-[82vh] py-6 px-2">
    <div class="w-full max-w-sm bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800/80 rounded-3xl p-6 shadow-2xl relative overflow-hidden">
        <!-- Glow -->
        <div class="absolute -top-12 -right-12 w-40 h-40 bg-orange-600/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="text-center mb-5">
            <h2 class="text-2xl font-bold text-white tracking-tight">Find your account</h2>
            <p class="text-xs text-slate-400 mt-1.5">
                Enter your email address or username to receive a verification code
            </p>
        </div>

        @if(session('code_sent'))
            <div class="mb-4 p-3 bg-emerald-950/80 border border-emerald-600/50 rounded-xl text-emerald-200 text-xs flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-emerald-400"></i>
                <span>{{ session('code_sent') }}</span>
            </div>
        @endif

        <!-- Form Step 1: Send Code -->
        <form action="{{ route('password.send_code') }}" method="POST" class="mb-5">
            @csrf
            <label for="identifier" class="block text-xs font-medium text-slate-300 mb-1">Email address or username</label>
            <div class="flex gap-2">
                <input type="text" id="identifier" name="identifier" value="{{ session('prefill_identifier', old('identifier')) }}" required
                    placeholder="Enter email or username"
                    class="flex-1 px-3.5 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-orange-500">
                <button type="submit" class="px-4 py-2.5 font-bold text-white text-xs rounded-xl gradient-orange-btn whitespace-nowrap">
                    Get Code
                </button>
            </div>
        </form>

        <!-- Form Step 2: Enter code & reset password (Diagram 3.7) -->
        <form action="{{ route('password.reset') }}" method="POST" class="space-y-3.5 border-t border-slate-800/80 pt-4">
            @csrf

            <!-- Enter Code -->
            <div>
                <label for="code" class="block text-xs font-medium text-slate-300 mb-1">Enter Code</label>
                <input type="text" id="code" name="code" value="{{ session('reset_code') }}" required
                    placeholder="e.g. 123456"
                    class="w-full px-3.5 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-orange-500">
            </div>

            <!-- New Password -->
            <div>
                <label for="password" class="block text-xs font-medium text-slate-300 mb-1">New Password</label>
                <input type="password" id="password" name="password" required
                    placeholder="••••••••"
                    class="w-full px-3.5 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-orange-500">
            </div>

            <!-- Re-type Password -->
            <div>
                <label for="password_confirmation" class="block text-xs font-medium text-slate-300 mb-1">Re-type Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                    placeholder="••••••••"
                    class="w-full px-3.5 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-orange-500">
            </div>

            <!-- Remember me checkbox (Diagram 3.7) -->
            <div class="flex items-center pt-1">
                <label class="flex items-center gap-2 cursor-pointer text-xs text-slate-300">
                    <input type="checkbox" name="remember" value="1" checked
                        class="rounded bg-slate-800 border-slate-700 text-orange-500 focus:ring-orange-500">
                    <span>Remember me</span>
                </label>
            </div>

            <!-- Submit button (SRS Diagram 3.7: Login Button with #ea5d06) -->
            <button type="submit" class="w-full py-3 px-4 font-bold text-white rounded-xl gradient-orange-btn">
                Reset & Sign In
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('login') }}" class="text-xs text-slate-400 hover:text-slate-200">
                <i class="fa-solid fa-arrow-left mr-1"></i> Back to Sign In
            </a>
        </div>
    </div>
</div>
@endsection
