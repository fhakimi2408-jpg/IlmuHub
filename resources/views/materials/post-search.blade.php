@extends('layouts.app')

@section('title', 'Search Results')

@section('content')
<div class="space-y-4">
    <!-- Top Search Header (SRS Diagram 3.2.3) -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-4 shadow-lg">
        <form action="{{ route('materials.search') }}" method="GET" class="flex gap-2">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </span>
                <input type="text" name="query" value="{{ request('query', request('course_code', request('title'))) }}"
                    placeholder="Search course code, topic..."
                    class="w-full pl-9 pr-3.5 py-2.5 bg-slate-950/80 border border-slate-700/80 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-orange-500">
            </div>
            <button type="submit" class="px-4 py-2.5 rounded-xl font-bold text-xs text-white gradient-orange-btn">
                Search
            </button>
            <a href="{{ route('materials.search') }}" class="px-3 py-2.5 rounded-xl text-xs font-medium text-slate-400 hover:text-white bg-slate-800 border border-slate-700 flex items-center justify-center" title="Advanced Search Form">
                <i class="fa-solid fa-sliders"></i>
            </a>
        </form>

        <!-- Active Search Chips -->
        <div class="flex items-center gap-2 mt-3 pt-3 border-t border-slate-800 text-xs text-slate-400 flex-wrap">
            <span class="font-semibold text-slate-300">Filtering:</span>
            @if(request('query'))
                <span class="px-2.5 py-0.5 rounded-full bg-orange-950/60 border border-orange-800/60 text-orange-300 flex items-center gap-1.5">
                    Query: "{{ request('query') }}"
                </span>
            @endif
            @if(request('course_code'))
                <span class="px-2.5 py-0.5 rounded-full bg-sky-950/60 border border-sky-800/60 text-sky-300 flex items-center gap-1.5">
                    Course: {{ request('course_code') }}
                </span>
            @endif
            <span class="ml-auto font-medium text-slate-400">
                Found {{ $materials->total() }} result(s)
            </span>
        </div>
    </div>

    <!-- Results Grid (SRS Diagram 3.2.3) -->
    @if($materials->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($materials as $material)
                <div class="bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800/90 rounded-2xl p-4 flex flex-col justify-between hover:border-orange-500/40 transition shadow-lg group">
                    <div>
                        <!-- Header with Course Code Badge -->
                        <div class="flex items-start justify-between gap-2 mb-2">
                            <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-sky-950 border border-sky-800/60 text-sky-300">
                                {{ $material->course_code }}
                            </span>
                            <div class="flex items-center text-amber-400 text-xs gap-1 font-bold">
                                <i class="fa-solid fa-star text-[11px]"></i>
                                <span>{{ $material->average_rating > 0 ? number_format($material->average_rating, 1) : 'New' }}</span>
                            </div>
                        </div>

                        <!-- Title -->
                        <a href="{{ route('materials.show', $material) }}" class="block">
                            <h4 class="text-sm font-bold text-white group-hover:text-orange-400 transition line-clamp-2 leading-snug">
                                {{ $material->title }}
                            </h4>
                        </a>

                        <p class="text-xs text-slate-400 mt-1 line-clamp-2 leading-relaxed">
                            {{ $material->description ?? 'Notes and study reference for ' . $material->course_code }}
                        </p>
                    </div>

                    <!-- Footer Details -->
                    <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                        <div class="flex items-center gap-1.5 truncate max-w-[130px]">
                            <img src="{{ $material->user->avatar_url }}" alt="{{ $material->user->name }}" class="w-4 h-4 rounded-full">
                            <span class="truncate">{{ $material->user->name }}</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('materials.download', $material) }}"
                                class="p-1.5 text-slate-400 hover:text-orange-400 hover:bg-slate-800 rounded transition" title="Download">
                                <i class="fa-solid fa-download"></i>
                            </a>
                            <a href="{{ route('materials.show', $material) }}"
                                class="text-orange-400 hover:text-orange-300 font-semibold">
                                View <i class="fa-solid fa-chevron-right text-[9px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pt-4">
            {{ $materials->links() }}
        </div>
    @else
        <!-- Unmatched Materials / Empty State (SRS Activity Diagram 3.6.1.9) -->
        <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-8 text-center max-w-md mx-auto my-6">
            <div class="w-16 h-16 rounded-full bg-slate-800/80 border border-slate-700 flex items-center justify-center text-slate-400 text-2xl mx-auto mb-4">
                <i class="fa-solid fa-file-circle-question"></i>
            </div>
            <h3 class="text-lg font-bold text-white mb-1">No Matching Materials</h3>
            <p class="text-xs text-slate-400 leading-relaxed mb-5">
                The system could not find materials matching your criteria. Try searching with a different course code or keyword.
            </p>
            <a href="{{ route('materials.search') }}" class="inline-block py-2.5 px-5 font-bold text-xs text-white rounded-xl gradient-orange-btn">
                Clear Filters
            </a>
        </div>
    @endif
</div>
@endsection
