@extends('layouts.auth')

@section('title', 'Sign Up Successful')

@section('content')
<div class="flex items-center justify-center min-h-[82vh] py-6 px-2">
    <div class="w-full max-w-sm bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800/80 rounded-3xl p-8 shadow-2xl relative text-center">
        <!-- Avatar Badge Icon -->
        <div class="mx-auto w-20 h-20 rounded-full bg-gradient-to-tr from-orange-500 to-amber-400 p-1 flex items-center justify-center shadow-lg mb-5 animate-bounce">
            <div class="w-full h-full rounded-full bg-slate-900 flex items-center justify-center text-orange-400 text-3xl">
                <i class="fa-solid fa-user-check"></i>
            </div>
        </div>

        <h2 class="text-2xl font-bold text-white mb-2">Sign Up Successful!</h2>
        <p class="text-xs text-slate-300 leading-relaxed mb-6">
            Your account has been created.<br>
            Please wait a moment, we are preparing for you...
        </p>

        <!-- Loading spinner as shown in Diagram 3.5 -->
        <div class="flex justify-center mb-6">
            <div class="w-8 h-8 border-3 border-orange-500/30 border-t-orange-500 rounded-full animate-spin"></div>
        </div>

        <a href="{{ route('home') }}" class="w-full block py-3 px-4 font-bold text-white rounded-xl gradient-orange-btn">
            Continue to MetaHub
        </a>
    </div>
</div>

<script>
    setTimeout(function() {
        window.location.href = "{{ route('home') }}";
    }, 2200);
</script>
@endsection
