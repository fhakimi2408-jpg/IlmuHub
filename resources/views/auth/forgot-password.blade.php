@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
{{-- Heading --}}
<div class="mb-6">
    <h2 class="text-3xl font-extrabold text-white tracking-tight">Find your account</h2>
    <p class="text-slate-400 text-sm mt-1.5">
        Enter your email address or username to receive a verification code.
    </p>
</div>

@if(session('code_sent'))
    <div class="mb-5 p-3.5 bg-emerald-950/80 border border-emerald-600/50 rounded-2xl text-emerald-200 text-sm flex items-center gap-2.5">
        <i class="fa-solid fa-circle-check text-emerald-400"></i>
        <span>{{ session('code_sent') }}</span>
    </div>
@endif

{{-- Step 1: Request Code --}}
<form action="{{ route('password.send_code') }}" method="POST" class="mb-6 pb-6 border-b border-slate-800">
    @csrf
    <label for="identifier" class="label">Email address or username</label>
    <div class="flex gap-2">
        <div class="field-icon flex-1">
            <i class="fa-solid fa-envelope icon"></i>
            <input type="text" id="identifier" name="identifier"
                   value="{{ session('prefill_identifier', old('identifier')) }}" required autofocus
                   autocomplete="username email"
                   placeholder="Enter email or username"
                   class="field">
        </div>
        <button type="submit" class="px-5 py-2.5 font-bold text-white text-sm rounded-xl gradient-orange-btn whitespace-nowrap">
            Get Code
        </button>
    </div>
</form>

{{-- Step 2: Enter code & reset password (SRS Diagram 3.7) --}}
<form action="{{ route('password.reset') }}" method="POST" class="space-y-4">
    @csrf

    {{-- Enter Code --}}
    <div>
        <label for="code" class="label">Verification Code</label>
        <div class="field-icon">
            <i class="fa-solid fa-key icon"></i>
            <input type="text" id="code" name="code" value="{{ session('reset_code') }}" required
                   autocomplete="one-time-code"
                   placeholder="e.g. 123456"
                   class="field">
        </div>
    </div>

    {{-- New Password --}}
    <div>
        <label for="password" class="label">New Password</label>
        <div class="field-icon">
            <i class="fa-solid fa-lock icon"></i>
            <input type="password" id="password" name="password" required
                   autocomplete="new-password"
                   placeholder="At least 6 characters"
                   class="field">
        </div>
    </div>

    {{-- Re-type Password --}}
    <div>
        <label for="password_confirmation" class="label">Confirm New Password</label>
        <div class="field-icon">
            <i class="fa-solid fa-shield-halved icon"></i>
            <input type="password" id="password_confirmation" name="password_confirmation" required
                   autocomplete="new-password"
                   placeholder="Re-type your password"
                   class="field">
        </div>
    </div>

    {{-- Remember me checkbox (Diagram 3.7) --}}
    <label class="flex items-center gap-2.5 cursor-pointer text-sm text-slate-300 select-none pt-1">
        <input type="checkbox" name="remember" value="1" checked
               class="rounded bg-slate-800 border-slate-600 text-orange-500 focus:ring-orange-500 focus:ring-offset-slate-900">
        <span>Remember me</span>
    </label>

    {{-- Submit button (SRS Diagram 3.7: Login Button with #ea5d06) --}}
    <button type="submit" class="w-full py-3.5 px-4 font-bold text-white rounded-xl gradient-orange-btn flex items-center justify-center gap-2">
        <i class="fa-solid fa-rotate-right"></i>
        <span>Reset & Sign In</span>
    </button>
</form>

{{-- Back to login --}}
<div class="text-center mt-6">
    <a href="{{ route('login') }}" class="text-xs text-slate-400 hover:text-white transition inline-flex items-center gap-1.5">
        <i class="fa-solid fa-arrow-left text-[11px]"></i>
        <span>Back to Sign In</span>
    </a>
</div>
@endsection
