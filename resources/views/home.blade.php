@extends('layouts.app')

@section('title', 'Home Feed')

@section('content')
<div class="space-y-6">

    <!-- Hero Banner (SRS Diagram 3.8) -->
    <div class="relative overflow-hidden rounded-3xl border border-slate-800 bg-gradient-to-r from-slate-900 via-orange-950/40 to-slate-900 p-6 shadow-2xl">
        <!-- Orange & Indigo glow accents -->
        <div class="absolute -top-10 -right-10 w-44 h-44 bg-orange-600/25 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-10 -left-10 w-44 h-44 bg-sky-600/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10">
            <div class="flex items-center justify-between mb-3">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-orange-500/20 text-orange-400 border border-orange-500/30">
                    <i class="fa-solid fa-sparkles text-[10px]"></i> IlmuHub Academic Portal
                </span>
                <span class="text-xs text-slate-400">
                    Hello, <strong class="text-white">{{ $user->name }}</strong>
                </span>
            </div>

            <!-- Banner quote from SRS Diagram 3.8 -->
            <h2 class="text-xl sm:text-2xl font-black text-white leading-tight mb-2 tracking-tight">
                Welcome to the inner circle.
            </h2>
            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-2xl font-light">
                You're not just studying now; you're mastering. Access advanced materials, collaborate with your peer, and contribute the high-quality notes that will become legendary. Leave your mark on the program.
            </p>

            <!-- Quick Search Input Bar -->
            <form action="{{ route('materials.search') }}" method="GET" class="mt-5 max-w-xl flex gap-2">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                    <input type="text" name="query" placeholder="Search course code, topic, notes... (e.g., DTN3023)"
                        class="w-full pl-9 pr-3.5 py-2.5 bg-slate-950/80 border border-slate-700/80 rounded-xl text-xs sm:text-sm text-white placeholder-slate-400 focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 shadow-inner">
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-xl font-bold text-xs sm:text-sm text-white gradient-orange-btn whitespace-nowrap">
                    Search
                </button>
            </form>
        </div>
    </div>

    <!-- Quick Course Filter Chips -->
    <div>
        <div class="flex items-center justify-between mb-2 px-1">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Popular Courses</h3>
            <a href="{{ route('materials.search') }}" class="text-xs text-orange-400 hover:text-orange-300 font-semibold">
                Explore All <i class="fa-solid fa-arrow-right text-[10px] ml-1"></i>
            </a>
        </div>
        <div class="flex gap-2 overflow-x-auto pb-2 scrollbar-none">
            @foreach($popularCourses as $course)
                <a href="{{ route('materials.search', ['course_code' => $course]) }}"
                    class="px-3.5 py-1.5 rounded-xl bg-slate-800/90 hover:bg-slate-700 border border-slate-700/80 text-xs font-semibold text-slate-200 hover:text-orange-400 whitespace-nowrap transition flex items-center gap-1.5 shadow-sm">
                    <i class="fa-solid fa-bookmark text-orange-400 text-[10px]"></i>
                    {{ $course }}
                </a>
            @endforeach
            <a href="{{ route('materials.search', ['faculty' => 'Meta Faculty (Computing)']) }}"
                class="px-3.5 py-1.5 rounded-xl bg-slate-800/90 hover:bg-slate-700 border border-slate-700/80 text-xs font-semibold text-sky-300 whitespace-nowrap transition flex items-center gap-1.5">
                <i class="fa-solid fa-microchip text-[10px]"></i>
                Meta Faculty
            </a>
        </div>
    </div>

    <!-- Popular Learning Materials (SRS Diagram 3.8 Grid) -->
    <div>
        <div class="flex items-center justify-between mb-3 px-1">
            <div class="flex items-center gap-2">
                <div class="w-2.5 h-2.5 rounded-full bg-orange-500"></div>
                <h3 class="text-base font-bold text-white">Popular Study Materials</h3>
            </div>
            <span class="text-xs text-slate-400">Most downloaded by students</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($popularMaterials as $material)
                <div class="bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800/90 rounded-2xl p-4 flex flex-col justify-between hover:border-orange-500/40 transition shadow-lg group">
                    <div>
                        <!-- Material Header with Course Tag -->
                        <div class="flex items-start justify-between gap-2 mb-2.5">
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
                            {{ $material->description ?? 'Notes and revision guide for ' . $material->course_code }}
                        </p>
                    </div>

                    <!-- Footer Info -->
                    <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                        <div class="flex items-center gap-1.5 truncate max-w-[130px]">
                            <img src="{{ $material->user->avatar_url }}" alt="{{ $material->user->name }}" class="w-4 h-4 rounded-full">
                            <span class="truncate">{{ $material->user->name }}</span>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            <span><i class="fa-solid fa-download text-[10px] text-slate-500 mr-1"></i>{{ $material->downloads_count }}</span>
                            <a href="{{ route('materials.show', $material) }}" class="text-orange-400 hover:text-orange-300 font-semibold">
                                View <i class="fa-solid fa-chevron-right text-[9px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Recent Uploads Section -->
    <div>
        <div class="flex items-center justify-between mb-3 px-1">
            <div class="flex items-center gap-2">
                <div class="w-2.5 h-2.5 rounded-full bg-sky-500"></div>
                <h3 class="text-base font-bold text-white">Recently Uploaded</h3>
            </div>
            <a href="{{ route('materials.search') }}" class="text-xs text-sky-400 hover:text-sky-300 font-semibold">
                View All
            </a>
        </div>

        <div class="space-y-2.5">
            @foreach($recentMaterials as $item)
                <div class="bg-slate-900/80 border border-slate-800/80 rounded-xl p-3 sm:p-4 flex items-center justify-between hover:border-slate-700 transition">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-orange-950/60 border border-orange-800/50 flex items-center justify-center text-orange-400 shrink-0">
                            <i class="fa-solid fa-file-pdf text-lg"></i>
                        </div>
                        <div class="min-w-0">
                            <a href="{{ route('materials.show', $item) }}" class="text-xs sm:text-sm font-bold text-white hover:text-orange-400 truncate block">
                                {{ $item->title }}
                            </a>
                            <div class="flex items-center gap-2 text-[11px] text-slate-400 mt-0.5">
                                <span class="text-sky-400 font-semibold">{{ $item->course_code }}</span>
                                <span>•</span>
                                <span>By {{ $item->user->name }}</span>
                                <span>•</span>
                                <span>{{ $item->formatted_file_size }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('materials.download', $item) }}"
                            class="p-2 text-slate-400 hover:text-orange-400 hover:bg-slate-800 rounded-lg transition" title="Download">
                            <i class="fa-solid fa-download"></i>
                        </a>
                        <a href="{{ route('materials.show', $item) }}"
                            class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold rounded-lg transition">
                            Details
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
