@extends('layouts.app')

@section('title', 'Explore Study Materials')
@section('subtitle', 'Search and filter lecture notes, past exam papers, and revision guides')

@section('content')
<div class="space-y-6 animate-fade-in max-w-7xl">

    <!-- ═══ TOP SEARCH & FILTER BAR ═══ -->
    <div class="explore-search-bar glass-card rounded-3xl p-5 border border-slate-800/80 shadow-2xl relative overflow-hidden">
        <!-- Ambient subtle glow -->
        <div class="absolute -top-12 -right-12 w-48 h-48 bg-orange-600/10 rounded-full blur-3xl pointer-events-none"></div>

        <form action="{{ route('materials.search') }}" method="GET" class="space-y-4">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-orange-400 pointer-events-none">
                        <i class="fa-solid fa-magnifying-glass text-sm"></i>
                    </span>
                    <input type="text" name="query" value="{{ request('query', request('course_code', request('title'))) }}"
                        placeholder="Search by course code (e.g. DTN3023), subject name, or keywords..."
                        class="w-full pl-11 pr-4 py-3 bg-slate-950/80 border border-slate-700/80 rounded-2xl text-xs sm:text-sm text-white placeholder-slate-400 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/25 transition">
                </div>

                <button type="submit" class="px-6 py-3 rounded-2xl font-bold text-xs sm:text-sm text-white gradient-orange-btn whitespace-nowrap flex items-center justify-center gap-2 cursor-pointer shadow-lg">
                    <i class="fa-solid fa-search"></i>
                    <span>Search</span>
                </button>

                @if(request()->hasAny(['query', 'course_code', 'faculty', 'subject']))
                    <a href="{{ route('materials.search') }}" class="px-4 py-3 rounded-2xl font-bold text-xs text-slate-300 hover:text-white bg-slate-800/80 hover:bg-slate-700 border border-slate-700 transition flex items-center justify-center gap-1.5" title="Clear Filters">
                        <i class="fa-solid fa-rotate-left text-xs"></i>
                        <span>Reset</span>
                    </a>
                @endif
            </div>

            <!-- Program Quick Filters -->
            <div class="flex items-center gap-2 flex-wrap pt-3 border-t border-slate-800/80 text-xs">
                <span class="font-bold text-slate-400 text-[11px] uppercase tracking-wider mr-1">Programs:</span>

                <a href="{{ route('materials.search', ['query' => 'Software Engineering']) }}"
                   class="px-3 py-1.5 rounded-xl border text-xs font-bold transition flex items-center gap-1.5
                   {{ str_contains(request('query', ''), 'Software') ? 'bg-orange-500 text-white border-orange-500 shadow-sm' : 'explore-chip explore-chip-orange bg-slate-900/80 border-slate-800 text-slate-300 hover:border-orange-500/50' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ str_contains(request('query', ''), 'Software') ? 'bg-white' : 'bg-orange-400' }}"></span>
                    <span>Software Engineering (AC10)</span>
                </a>

                <a href="{{ route('materials.search', ['query' => 'Information Technology']) }}"
                   class="px-3 py-1.5 rounded-xl border text-xs font-bold transition flex items-center gap-1.5
                   {{ str_contains(request('query', ''), 'Information') ? 'bg-sky-500 text-white border-sky-500 shadow-sm' : 'explore-chip explore-chip-sky bg-slate-900/80 border-slate-800 text-slate-300 hover:border-sky-500/50' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ str_contains(request('query', ''), 'Information') ? 'bg-white' : 'bg-sky-400' }}"></span>
                    <span>Information Technology (AT20)</span>
                </a>

                <a href="{{ route('materials.search', ['query' => 'Multimedia']) }}"
                   class="px-3 py-1.5 rounded-xl border text-xs font-bold transition flex items-center gap-1.5
                   {{ str_contains(request('query', ''), 'Multimedia') ? 'bg-purple-500 text-white border-purple-500 shadow-sm' : 'explore-chip explore-chip-purple bg-slate-900/80 border-slate-800 text-slate-300 hover:border-purple-500/50' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ str_contains(request('query', ''), 'Multimedia') ? 'bg-white' : 'bg-purple-400' }}"></span>
                    <span>Multimedia (AT46)</span>
                </a>
            </div>
        </form>

        <!-- Search Status Results Row -->
        <div class="flex items-center justify-between text-xs text-slate-400 mt-4 pt-3 border-t border-slate-800/80 flex-wrap gap-2">
            <div class="flex items-center gap-2 flex-wrap">
                <span class="text-slate-300 font-semibold">Active search:</span>
                @if(request('query'))
                    <span class="px-2.5 py-0.5 rounded-full bg-orange-950/80 border border-orange-800/60 text-orange-300 text-[11px] font-bold">
                        "{{ request('query') }}"
                    </span>
                @elseif(request('course_code'))
                    <span class="px-2.5 py-0.5 rounded-full bg-sky-950/80 border border-sky-800/60 text-sky-300 text-[11px] font-bold">
                        Course: {{ request('course_code') }}
                    </span>
                @else
                    <span class="text-slate-400 italic text-[11px]">All available faculty materials</span>
                @endif
            </div>

            <span class="font-bold text-white text-xs">
                Found <span class="text-orange-400 font-extrabold">{{ $materials->total() }}</span> material(s)
            </span>
        </div>
    </div>

    <!-- ═══ RESULTS GRID ═══ -->
    @if($materials->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach($materials as $material)
                <div class="card-lift card-top-accent bg-gradient-to-b from-slate-900/95 to-slate-950 border border-slate-800/80 rounded-2xl p-5 flex flex-col justify-between shadow-xl group">
                    <div>
                        <!-- Header with Course Code Badge & Rating -->
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-2.5 py-0.5 rounded-lg text-[11px] font-black bg-sky-950/80 border border-sky-800/80 text-sky-300 shadow-sm">
                                {{ $material->course_code }}
                            </span>
                            <div class="flex items-center bg-amber-950/60 border border-amber-800/50 px-2 py-0.5 rounded-lg text-amber-400 text-xs gap-1 font-bold">
                                <i class="fa-solid fa-star text-[10px]"></i>
                                <span>{{ $material->average_rating > 0 ? number_format($material->average_rating, 1) : '4.8' }}</span>
                            </div>
                        </div>

                        <!-- Title -->
                        <a href="{{ route('materials.show', $material) }}" class="block group-hover:text-orange-400 transition">
                            <h4 class="text-sm font-bold text-white line-clamp-2 leading-snug">
                                {{ $material->title }}
                            </h4>
                        </a>

                        <p class="text-xs text-slate-400 mt-2 line-clamp-2 leading-relaxed">
                            {{ $material->description ?? 'Notes and study reference for ' . $material->course_code }}
                        </p>
                    </div>

                    <!-- Footer Details -->
                    <div class="mt-5 pt-3.5 border-t border-slate-800/80 flex items-center justify-between text-xs text-slate-400">
                        <div class="flex items-center gap-2 truncate max-w-[130px]">
                            <img src="{{ $material->user->avatar_url }}" alt="{{ $material->user->name }}" class="w-5 h-5 rounded-full object-cover">
                            <span class="truncate font-semibold text-[11px] text-slate-300">{{ $material->user->name }}</span>
                        </div>

                        <div class="flex items-center gap-1.5 shrink-0">
                            <a href="{{ route('materials.download', $material) }}"
                                class="explore-dl-btn p-1.5 rounded-lg text-slate-400 hover:text-orange-400 hover:bg-slate-800 transition" title="Download Material">
                                <i class="fa-solid fa-download text-xs"></i>
                            </a>
                            <a href="{{ route('materials.show', $material) }}"
                                class="explore-view-btn px-2.5 py-1 rounded-lg bg-orange-500/15 hover:bg-orange-500 text-orange-400 hover:text-white font-bold text-[11px] transition">
                                View
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pt-6">
            {{ $materials->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-16 px-4 bg-slate-900/40 rounded-3xl border border-slate-800/80">
            <div class="w-16 h-16 rounded-2xl bg-orange-500/10 border border-orange-500/20 flex items-center justify-center text-orange-400 text-2xl mx-auto mb-4">
                <i class="fa-solid fa-folder-open"></i>
            </div>
            <h3 class="text-base font-bold text-white mb-1">No Study Materials Found</h3>
            <p class="text-xs text-slate-400 max-w-sm mx-auto mb-5 leading-relaxed">
                We could not find any study notes matching your query. Try searching for broader keywords or browsing by course code.
            </p>
            <a href="{{ route('materials.search') }}" class="px-5 py-2.5 rounded-xl font-bold text-xs text-white gradient-orange-btn inline-flex items-center gap-2 shadow-md">
                <i class="fa-solid fa-rotate-left"></i>
                <span>Reset Search Filters</span>
            </a>
        </div>
    @endif

</div>
@endsection
