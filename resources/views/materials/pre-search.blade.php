@extends('layouts.app')

@section('title', 'Search Study Materials')

@section('content')
<div class="flex items-center justify-center min-h-[78vh] py-6 px-2">
    <div class="explore-presearch-card w-full max-w-sm bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800/80 rounded-3xl p-6 shadow-2xl relative text-center">
        <!-- Glow -->
        <div class="absolute -top-12 -left-12 w-44 h-44 bg-orange-600/20 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Top Header & Logo (SRS Diagram 3.2.2) -->
        <div class="flex justify-center mb-4">
            <x-logo size="sm" :showText="true" />
        </div>

        <!-- Discovery Quote (SRS Diagram 3.2.2) -->
        <div class="explore-quote-box mb-6 bg-slate-800/40 p-3.5 rounded-2xl border border-slate-800 text-left">
            <h3 class="text-sm font-bold text-white mb-1">
                Discover your next learning resource
            </h3>
            <p class="text-xs text-slate-300 font-light leading-relaxed">
                among hundreds of academic materials shared by students and alumni.
            </p>
        </div>

        <!-- Search Form (SRS Diagram 3.2.2 Pre Search Screen) -->
        <form action="{{ route('materials.search') }}" method="GET" class="space-y-3.5 text-left">

            <!-- Title Form -->
            <div>
                <label for="title" class="block text-xs font-semibold text-slate-300 mb-1">Title</label>
                <input type="text" id="title" name="title" placeholder="e.g. Computer System, Falsafah..."
                    class="w-full px-3.5 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-xs sm:text-sm text-white placeholder-slate-500 focus:outline-none focus:border-orange-500">
            </div>

            <!-- Course Code -->
            <div>
                <label for="course_code" class="block text-xs font-semibold text-slate-300 mb-1">Course Code</label>
                <input type="text" id="course_code" name="course_code" placeholder="e.g. DTN3023, DTS3012, UPU3112"
                    class="w-full px-3.5 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-xs sm:text-sm text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 uppercase">
            </div>

            <!-- Date Published -->
            <div>
                <label for="date_published" class="block text-xs font-semibold text-slate-300 mb-1">Date Published</label>
                <input type="date" id="date_published" name="date_published"
                    class="w-full px-3.5 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-xs sm:text-sm text-slate-200 focus:outline-none focus:border-orange-500">
            </div>

            <div class="relative py-1 text-center">
                <span class="text-[11px] text-slate-500 italic">or enter a search term</span>
            </div>

            <!-- Search Term -->
            <div>
                <input type="text" name="query" placeholder="Type keywords, author name, or topic..."
                    class="w-full px-3.5 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-xs sm:text-sm text-white placeholder-slate-500 focus:outline-none focus:border-orange-500">
            </div>

            <!-- Search Button (SRS Diagram 3.2.2: Fredoka, Background #ea5d06) -->
            <button type="submit" class="w-full py-3 px-4 font-bold text-white rounded-xl gradient-orange-btn mt-2">
                Search
            </button>
        </form>
    </div>
</div>
@endsection
