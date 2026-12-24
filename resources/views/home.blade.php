@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

    <!-- ═══ WELCOME HERO BANNER ═══ -->
    <div class="relative overflow-hidden rounded-3xl border border-slate-800 bg-gradient-to-r from-slate-900 via-orange-950/30 to-slate-900 p-6 sm:p-8 shadow-2xl">
        <!-- Glow Orbs -->
        <div class="absolute -top-12 -right-12 w-52 h-52 bg-orange-600/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-12 -left-12 w-52 h-52 bg-sky-600/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-orange-500/15 text-orange-400 border border-orange-500/30">
                        <i class="fa-solid fa-sparkles text-[10px]"></i> {{ __('app.student_portal') }}
                    </span>
                    @if($user->faculty)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-800 text-slate-300 border border-slate-700">
                            {{ $user->faculty }}
                        </span>
                    @endif
                </div>

                <div class="text-xs text-slate-400">
                    {{ __('app.semester') }} <strong class="text-white">{{ $user->semester ?? 1 }}</strong> • {{ ucfirst($user->role) }}
                </div>
            </div>

            <!-- Personalized Greeting -->
            <h1 class="text-2xl sm:text-3xl font-black text-white leading-tight mb-2 tracking-tight">
                {{ __('app.welcome_back') }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 via-amber-300 to-orange-500">{{ $user->name }}</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-2xl font-light">
                {{ __('app.hero_subtitle') }}
            </p>

            <!-- Quick Search Form -->
            <form action="{{ route('materials.search') }}" method="GET" class="mt-6 max-w-2xl flex flex-col sm:flex-row gap-2.5">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                    <input type="text" name="query" placeholder="{{ __('app.search_placeholder') }}"
                           class="w-full pl-9 pr-3.5 py-3 bg-slate-950/80 border border-slate-700/80 rounded-xl text-xs sm:text-sm text-white placeholder-slate-400 focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 shadow-inner">
                </div>
                <button type="submit" class="px-6 py-3 rounded-xl font-bold text-xs sm:text-sm text-white gradient-orange-btn whitespace-nowrap cursor-pointer">
                    <i class="fa-solid fa-arrow-right mr-1.5"></i> {{ __('app.find_notes') }}
                </button>
            </form>
        </div>
    </div>

    <!-- ═══ QUICK COURSE FILTER CHIPS ═══ -->
    <div>
        <div class="flex items-center justify-between mb-2.5 px-1">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">
                <i class="fa-solid fa-bolt text-amber-400 mr-1.5"></i> {{ __('app.popular_courses') }}
            </h2>
            <a href="{{ route('materials.search') }}" class="text-xs text-orange-400 hover:text-orange-300 font-semibold transition">
                {{ __('app.explore_all_courses') }} <i class="fa-solid fa-arrow-right text-[10px] ml-1"></i>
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
                FKMT Computing
            </a>
            <a href="{{ route('materials.search', ['query' => 'Past Year']) }}"
               class="px-3.5 py-1.5 rounded-xl bg-slate-800/90 hover:bg-slate-700 border border-slate-700/80 text-xs font-semibold text-amber-300 whitespace-nowrap transition flex items-center gap-1.5">
                <i class="fa-solid fa-file-lines text-[10px]"></i>
                Exam Past Years
            </a>
        </div>
    </div>

    <!-- ═══ POPULAR STUDY MATERIALS GRID ═══ -->
    <div>
        <div class="flex items-center justify-between mb-3.5 px-1">
            <div class="flex items-center gap-2">
                <div class="w-2.5 h-2.5 rounded-full bg-orange-500"></div>
                <h2 class="text-base font-bold text-white">{{ __('app.popular_materials') }}</h2>
            </div>
            <span class="text-xs text-slate-400">{{ __('app.most_downloaded') }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            @forelse($popularMaterials as $material)
                <div class="bg-gradient-to-b from-slate-900 to-slate-900/95 border border-slate-800/90 rounded-2xl p-4 flex flex-col justify-between hover:border-orange-500/40 hover:shadow-lg transition group">
                    <div>
                        <!-- Header: Course Code & Rating -->
                        <div class="flex items-center justify-between mb-2.5">
                            <span class="px-2.5 py-1 rounded-lg bg-orange-500/10 text-orange-400 border border-orange-500/20 text-xs font-bold uppercase tracking-wider">
                                {{ $material->course_code }}
                            </span>
                            <div class="flex items-center text-amber-400 text-xs gap-1 font-bold">
                                <i class="fa-solid fa-star text-[11px]"></i>
                                <span>{{ $material->average_rating > 0 ? number_format($material->average_rating, 1) : __('app.rating_new') }}</span>
                            </div>
                        </div>

                        <!-- Title -->
                        <a href="{{ route('materials.show', $material) }}" class="block">
                            <h3 class="text-sm font-bold text-white group-hover:text-orange-400 transition line-clamp-2 leading-snug">
                                {{ $material->title }}
                            </h3>
                        </a>

                        <p class="text-xs text-slate-400 mt-1.5 line-clamp-2 leading-relaxed font-light">
                            {{ $material->description ?? 'Notes and revision guide for ' . $material->course_code }}
                        </p>
                    </div>

                    <!-- Footer Info -->
                    <div class="mt-4 pt-3 border-t border-slate-800 flex items-center justify-between text-[11px] text-slate-400">
                        <div class="flex items-center gap-1.5 truncate max-w-[130px]">
                            <img src="{{ $material->user->avatar_url }}" alt="{{ $material->user->name }}" class="w-4 h-4 rounded-full object-cover">
                            <span class="truncate">{{ $material->user->name }}</span>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            <span><i class="fa-solid fa-download text-[10px] text-slate-500 mr-1"></i>{{ $material->downloads_count }}</span>
                            <a href="{{ route('materials.show', $material) }}" class="text-orange-400 hover:text-orange-300 font-semibold">
                                {{ __('app.view') }} <i class="fa-solid fa-chevron-right text-[9px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center bg-slate-900/40 rounded-2xl border border-dashed border-slate-800">
                    <i class="fa-solid fa-folder-open text-3xl text-slate-600 mb-2"></i>
                    <p class="text-sm text-slate-400">{{ __('app.no_materials_yet') }}</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- ═══ RECENTLY UPLOADED MATERIALS ═══ -->
    <div>
        <div class="flex items-center justify-between mb-3.5 px-1">
            <div class="flex items-center gap-2">
                <div class="w-2.5 h-2.5 rounded-full bg-sky-500"></div>
                <h2 class="text-base font-bold text-white">{{ __('app.recently_uploaded') }}</h2>
            </div>
            <a href="{{ route('materials.search') }}" class="text-xs text-sky-400 hover:text-sky-300 font-semibold transition">
                {{ __('app.view_all') }} <i class="fa-solid fa-arrow-right text-[10px] ml-1"></i>
            </a>
        </div>

        <div class="space-y-2.5">
            @forelse($recentMaterials as $item)
                <div class="bg-slate-900/80 border border-slate-800/80 rounded-xl p-3.5 sm:p-4 flex items-center justify-between hover:border-slate-700 transition">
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
                                <span>{{ __('app.by_uploader') }} {{ $item->user->name }}</span>
                                <span>•</span>
                                <span>{{ $item->formatted_file_size }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('materials.download', $item) }}"
                           class="p-2 text-slate-400 hover:text-orange-400 hover:bg-slate-800 rounded-lg transition" title="{{ __('app.download') }}">
                            <i class="fa-solid fa-download"></i>
                        </a>
                        <a href="{{ route('materials.show', $item) }}"
                           class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold rounded-lg transition">
                            {{ __('app.details') }}
                        </a>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-xs text-slate-500">
                    {{ __('app.no_recent_materials') }}
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
