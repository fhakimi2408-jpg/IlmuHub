@extends('layouts.app')

@section('title', 'My Profile')
@section('subtitle', 'Manage your student account settings and academic profile')

@section('content')
<div class="max-w-4xl space-y-6 animate-fade-in">

    <!-- ═══ PROFILE COVER & HEADER CARD ═══ -->
    <div class="glass-card rounded-3xl border border-slate-800/80 overflow-hidden shadow-2xl relative">
        <!-- Banner background -->
        <div class="h-32 sm:h-44 bg-gradient-to-r from-orange-600/30 via-slate-900 to-sky-600/25 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent"></div>
            <!-- Glow lights -->
            <div class="absolute top-0 right-10 w-48 h-48 bg-orange-500/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 left-10 w-48 h-48 bg-sky-500/20 rounded-full blur-3xl pointer-events-none"></div>
        </div>

        <div class="px-6 sm:px-8 pb-8 pt-0 relative">
            <div class="flex flex-col sm:flex-row items-center sm:items-end justify-between gap-5 -mt-16 sm:-mt-20 mb-6 text-center sm:text-left">
                <!-- Avatar + Main Info -->
                <div class="flex flex-col sm:flex-row items-center gap-5">
                    <div class="relative group shrink-0">
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                             class="w-28 h-28 sm:w-32 sm:h-32 rounded-3xl object-cover ring-4 ring-slate-900 shadow-2xl bg-slate-800">
                        <span class="absolute bottom-1.5 right-1.5 w-5 h-5 rounded-full bg-emerald-500 border-4 border-slate-900 shadow-sm" title="Online Active"></span>
                    </div>

                    <div class="pt-2">
                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 mb-1">
                            <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight">{{ $user->name }}</h2>
                            <span class="px-3 py-0.5 rounded-full text-xs font-black shadow-sm
                                {{ $user->isSenior() ? 'bg-amber-950 text-amber-300 border border-amber-700/60' :
                                  ($user->isAlumni() ? 'bg-purple-950 text-purple-300 border border-purple-700/60' :
                                  'bg-sky-950 text-sky-300 border border-sky-700/60') }}">
                                <i class="fa-solid fa-graduation-cap mr-1"></i>{{ ucfirst($user->role) }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2 mt-0.5 justify-center sm:justify-start">
                            <span class="text-xs text-orange-400 font-mono font-bold">{{ '@' . $user->username }}</span>
                            @if($user->matric_no)
                                <span class="text-slate-500">•</span>
                                <span class="text-xs text-slate-300 font-mono bg-slate-800 px-2 py-0.2 rounded-md border border-slate-700 font-semibold">{{ $user->matric_no }}</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $user->email }}</p>
                    </div>
                </div>

                <!-- Primary Action (Edit Profile) -->
                <div class="shrink-0 flex items-center gap-2">
                    <a href="{{ route('profile.edit') }}"
                       class="px-5 py-2.5 rounded-xl font-bold text-xs sm:text-sm text-white gradient-orange-btn inline-flex items-center gap-2 shadow-lg">
                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                        <span>Edit Profile</span>
                    </a>
                </div>
            </div>

            <!-- Bio / Status block -->
            @if($user->bio || $user->status_message)
                <div class="p-4 rounded-2xl bg-slate-900/80 border border-slate-800/80 text-xs text-slate-300 mb-6 leading-relaxed flex items-start gap-3">
                    <i class="fa-solid fa-quote-left text-orange-400/60 text-base mt-0.5 shrink-0"></i>
                    <div>
                        <p>{{ $user->bio ?? $user->status_message }}</p>
                    </div>
                </div>
            @endif

            <!-- ═══ METRICS & DETAILS GRID ═══ -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-4 border-t border-slate-800/80">
                <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800/60 text-center">
                    <span class="text-2xl sm:text-3xl font-black text-orange-400 block">{{ $totalUploads }}</span>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Uploads</span>
                </div>

                <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800/60 text-center">
                    <span class="text-2xl sm:text-3xl font-black text-sky-400 block">{{ $totalDownloads }}</span>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Downloads</span>
                </div>

                <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800/60 text-center">
                    <span class="text-2xl sm:text-3xl font-black text-emerald-400 block">
                        {{ $user->semester ? 'Sem ' . $user->semester : 'Alumni' }}
                    </span>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Academic Level</span>
                </div>

                <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800/60 text-center">
                    <span class="text-2xl sm:text-3xl font-black text-purple-400 block">
                        {{ $user->created_at ? $user->created_at->format('M Y') : 'Active' }}
                    </span>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Member Since</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ ACADEMIC INFORMATION & SYSTEM ACTIONS ═══ -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <!-- Faculty & Campus Details -->
        <div class="sm:col-span-2 glass-card rounded-3xl p-6 border border-slate-800/80 space-y-4">
            <h3 class="text-sm font-extrabold text-white flex items-center gap-2">
                <i class="fa-solid fa-building-columns text-orange-400"></i>
                <span>Academic Information</span>
            </h3>

            <div class="space-y-3 text-xs">
                <div class="flex items-center justify-between p-3 rounded-xl bg-slate-900/70 border border-slate-800">
                    <span class="text-slate-400 font-medium">Matric Number</span>
                    <span class="text-white font-mono font-bold">{{ $user->matric_no ?? 'Not set' }}</span>
                </div>
                <div class="flex items-center justify-between p-3 rounded-xl bg-slate-900/70 border border-slate-800">
                    <span class="text-slate-400 font-medium">Faculty / Department</span>
                    <div class="flex items-center gap-2">
                        <span class="text-white font-bold">{{ $user->faculty ?? \App\Models\User::FACULTY_NAME }}</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-orange-950/80 text-orange-400 border border-orange-800/60">META UPSI</span>
                    </div>
                </div>
                <div class="flex items-center justify-between p-3 rounded-xl bg-slate-900/70 border border-slate-800">
                    <span class="text-slate-400 font-medium">Institutional Email</span>
                    <span class="text-white font-mono font-semibold">{{ $user->email }}</span>
                </div>
                <div class="flex items-center justify-between p-3 rounded-xl bg-slate-900/70 border border-slate-800">
                    <span class="text-slate-400 font-medium">Account Role Permission</span>
                    <span class="text-emerald-400 font-bold flex items-center gap-1.5">
                        <i class="fa-solid fa-shield-check"></i>
                        {{ $user->canUpload() ? 'Upload & Download Access' : 'Verified Student Access' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Quick System Utilities -->
        <div class="glass-card rounded-3xl p-6 border border-slate-800/80 space-y-4 flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-extrabold text-white flex items-center gap-2">
                    <i class="fa-solid fa-sliders text-sky-400"></i>
                    <span>Account Actions</span>
                </h3>
                <p class="text-xs text-slate-400 mt-1">Manage system storage & authentication</p>
            </div>

            <div class="space-y-2.5">
                <!-- Clear Cache -->
                <form action="{{ route('profile.clear-cache') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full py-2.5 px-4 font-bold text-slate-200 hover:text-white bg-slate-800/80 hover:bg-slate-700 border border-slate-700 rounded-xl transition text-xs flex items-center justify-center gap-2">
                        <i class="fa-solid fa-broom text-orange-400"></i>
                        <span>Clear Cached Data</span>
                    </button>
                </form>

                <!-- Logout -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full py-2.5 px-4 font-bold text-rose-300 hover:text-rose-100 bg-rose-950/40 hover:bg-rose-900/60 border border-rose-800/40 rounded-xl transition text-xs flex items-center justify-center gap-2">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        <span>Sign Out of Account</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
