@extends('layouts.app')

@section('title', 'My Account')

@section('content')
<div class="flex items-center justify-center min-h-[78vh] py-6 px-2">
    <div class="w-full max-w-sm bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800/80 rounded-3xl p-6 shadow-2xl relative text-center">
        <!-- Glow -->
        <div class="absolute -top-10 -left-10 w-40 h-40 bg-orange-600/20 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Header -->
        <div class="flex items-center justify-between mb-6 pb-3 border-b border-slate-800/80">
            <a href="{{ route('home') }}" class="text-slate-400 hover:text-white p-1">
                <i class="fa-solid fa-arrow-left text-sm"></i>
            </a>
            <h2 class="text-lg font-bold text-white tracking-tight">My Account</h2>
            <div class="w-6"></div> <!-- spacer -->
        </div>

        <!-- User Avatar & Identity (SRS Diagram 3.8 User Account) -->
        <div class="mb-5">
            <div class="relative inline-block">
                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                    class="w-24 h-24 rounded-full ring-4 ring-orange-500/40 object-cover shadow-xl mx-auto">
                <span class="absolute bottom-1 right-1 w-5 h-5 rounded-full bg-emerald-500 border-2 border-slate-900" title="Online"></span>
            </div>

            <h3 class="text-lg font-bold text-white mt-3">{{ $user->name }}</h3>
            <p class="text-xs text-orange-400 font-mono mt-0.5">{{ '@' . $user->username }}</p>
            <p class="text-xs text-slate-400 mt-0.5 truncate">{{ $user->email }}</p>

            <!-- Role Badge -->
            <div class="mt-2.5 flex justify-center gap-1.5 flex-wrap">
                <span class="px-3 py-1 rounded-full text-xs font-bold
                    {{ $user->isSenior() ? 'bg-amber-950 text-amber-300 border border-amber-700/60' : 
                      ($user->isAlumni() ? 'bg-purple-950 text-purple-300 border border-purple-700/60' : 
                      'bg-sky-950 text-sky-300 border border-sky-700/60') }}">
                    <i class="fa-solid fa-id-badge mr-1"></i>
                    {{ ucfirst($user->role) }} User
                </span>
                @if($user->semester)
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-slate-800 text-slate-300 border border-slate-700">
                        Semester {{ $user->semester }}
                    </span>
                @endif
            </div>

            @if($user->faculty)
                <p class="text-[11px] text-slate-400 mt-2">
                    <i class="fa-solid fa-building-columns mr-1 text-slate-500"></i> {{ $user->faculty }}
                </p>
            @endif
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 gap-3 mb-6 bg-slate-800/40 p-3 rounded-2xl border border-slate-800">
            <div class="text-center">
                <span class="text-xl font-bold text-orange-400 block">{{ $totalUploads }}</span>
                <span class="text-[10px] text-slate-400 uppercase font-semibold">Uploads</span>
            </div>
            <div class="text-center border-l border-slate-800">
                <span class="text-xl font-bold text-sky-400 block">{{ $totalDownloads }}</span>
                <span class="text-[10px] text-slate-400 uppercase font-semibold">Downloads</span>
            </div>
        </div>

        <!-- Action Buttons (Diagram 3.8 User Account: Edit Profile, Clear Cache, Logout) -->
        <div class="space-y-2.5">
            <!-- Edit Profile Button -->
            <a href="{{ route('profile.edit') }}"
                class="w-full block py-3 px-4 font-bold text-white rounded-xl gradient-orange-btn">
                Edit Profile
            </a>

            <!-- Clear Cache Button -->
            <form action="{{ route('profile.clear-cache') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full py-2.5 px-4 font-bold text-white bg-slate-800 hover:bg-slate-700 border border-slate-700 rounded-xl transition text-xs flex items-center justify-center gap-2">
                    <i class="fa-solid fa-broom text-orange-400"></i> Clear Cache
                </button>
            </form>

            <!-- Logout Button -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full py-2.5 px-4 font-bold text-rose-300 bg-rose-950/40 hover:bg-rose-900/50 border border-rose-800/40 rounded-xl transition text-xs flex items-center justify-center gap-2">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
