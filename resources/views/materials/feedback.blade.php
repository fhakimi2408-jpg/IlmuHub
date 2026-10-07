@extends('layouts.app')

@section('title', 'Feedback & Evaluation - ' . $material->title)

@section('content')
<div class="max-w-xl mx-auto space-y-4 pb-8">
    <!-- Header (SRS Diagram 3.3.2) -->
    <div class="flex items-center justify-between bg-slate-900/90 border border-slate-800 rounded-2xl px-4 py-3 shadow-md">
        <a href="{{ route('materials.show', $material) }}" class="text-slate-400 hover:text-white flex items-center gap-1.5 text-xs font-semibold">
            <i class="fa-solid fa-arrow-left"></i> Back to Material
        </a>
        <h2 class="text-xs sm:text-sm font-bold text-white">Feedback & Evaluation</h2>

        @if(Auth::user()->canRateOrReview())
            <a href="{{ route('materials.show', $material) }}"
                class="px-3 py-1.5 rounded-xl text-xs font-bold text-white bg-orange-600 hover:bg-orange-500 shadow-md">
                Leave Review
            </a>
        @else
            <span class="text-[11px] text-slate-500">View Only</span>
        @endif
    </div>

    <!-- Rating Summary & Breakdown (SRS Diagram 3.6.1.11 & Diagram 3.3.2) -->
    <div class="bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800 rounded-3xl p-5 shadow-xl">
        <div class="flex flex-col sm:flex-row items-center gap-6 pb-5 border-b border-slate-800">
            <!-- Overall Score Badge -->
            <div class="text-center sm:text-left flex flex-col items-center">
                <span class="text-4xl font-black text-amber-400 tracking-tight">
                    {{ $material->average_rating > 0 ? number_format($material->average_rating, 1) : '5.0' }}
                </span>
                <div class="flex items-center text-amber-400 text-xs gap-1 mt-1">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fa-solid fa-star {{ $i <= round($material->average_rating) ? 'text-amber-400' : 'text-slate-600' }} text-xs"></i>
                    @endfor
                </div>
                <span class="text-[11px] text-slate-400 mt-1">
                    Based on {{ $material->ratings_count }} rating(s)
                </span>
            </div>

            <!-- Breakdown Bars -->
            <div class="flex-1 w-full space-y-1.5">
                @foreach($material->rating_breakdown as $star => $data)
                    <div class="flex items-center gap-2 text-xs">
                        <span class="w-10 text-slate-400 font-medium text-right">{{ $star }} star</span>
                        <div class="flex-1 h-2 rounded-full bg-slate-800 overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-amber-500 to-orange-500 rounded-full" style="width: {{ $data['percentage'] }}%"></div>
                        </div>
                        <span class="w-8 text-[11px] text-slate-400 text-right">{{ $data['percentage'] }}%</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Written Reviews List (SRS Diagram 3.3.2 View Review Screen) -->
        <div class="mt-5 space-y-3">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">
                Student Reviews ({{ $material->reviews->count() }})
            </h3>

            @forelse($material->reviews as $review)
                <div class="bg-slate-900/90 rounded-2xl p-4 border border-slate-800 space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <img src="{{ $review->user->avatar_url }}" alt="{{ $review->user->name }}" class="w-8 h-8 rounded-full">
                            <div>
                                <h4 class="text-xs font-bold text-white">{{ $review->user->name }}</h4>
                                <span class="text-[10px] text-orange-400 font-medium">{{ ucfirst($review->user->role) }}</span>
                            </div>
                        </div>
                        <span class="text-[11px] text-slate-500">{{ $review->created_at->diffForHumans() }}</span>
                    </div>

                    <p class="text-xs text-slate-200 leading-relaxed pl-1">
                        {{ $review->comment }}
                    </p>

                    <!-- Helpful Vote Button (SRS Table 3.13) -->
                    <div class="pt-2 flex items-center justify-end">
                        <form action="{{ route('reviews.helpful', $review) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-800/80 hover:bg-slate-800 text-[11px] text-slate-300 hover:text-orange-400 transition border border-slate-700/80">
                                <i class="fa-regular fa-thumbs-up text-xs"></i>
                                <span>Helpful ({{ $review->helpful_votes }})</span>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <i class="fa-regular fa-comment-dots text-3xl text-slate-600 mb-2 block"></i>
                    <p class="text-xs text-slate-400">No written reviews yet for this material.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
