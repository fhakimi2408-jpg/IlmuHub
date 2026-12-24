@extends('layouts.app')

@section('title', $material->title)

@section('content')
<div class="max-w-2xl mx-auto space-y-4 pb-8">

    <!-- Top Action Bar (SRS Diagram 3.1.2) -->
    <div class="flex items-center justify-between bg-slate-900/90 border border-slate-800 rounded-2xl px-4 py-3 shadow-md">
        <a href="javascript:history.back()" class="text-slate-400 hover:text-white flex items-center gap-1.5 text-xs font-semibold">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>

        <div class="flex items-center gap-2">
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-sky-950 border border-sky-800/80 text-sky-300">
                {{ $material->course_code }}
            </span>
            <span class="text-xs text-slate-400">Study Material</span>
        </div>

        <div class="flex items-center gap-2">
            <!-- Share Button (SRS Diagram 3.1.2 & 3.1.3) -->
            <button type="button" onclick="document.getElementById('share-modal').classList.remove('hidden')"
                class="p-2 text-slate-300 hover:text-orange-400 hover:bg-slate-800 rounded-xl transition" title="Share Material">
                <i class="fa-solid fa-share-nodes text-base"></i>
            </button>

            <!-- Download Button (SRS Diagram 3.1.2) -->
            <a href="{{ route('materials.download', $material) }}"
                class="px-3.5 py-1.5 rounded-xl font-bold text-xs text-white gradient-orange-btn flex items-center gap-1.5 shadow-md">
                <i class="fa-solid fa-download"></i> Download
            </a>
        </div>
    </div>

    <!-- Study Material Card / Details (SRS Diagram 3.1.2) -->
    <div class="bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800 rounded-3xl p-5 shadow-xl">
        <!-- Topic & Title -->
        <div class="mb-3">
            <span class="text-[11px] font-bold uppercase tracking-wider text-orange-400 block mb-1">
                {{ $material->topic ?? 'Study Notes' }}
            </span>
            <h1 class="text-lg sm:text-xl font-extrabold text-white leading-snug">
                {{ $material->title }}
            </h1>
            <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                {{ $material->description ?? 'Academic study resources and notes uploaded to MetaHub.' }}
            </p>
        </div>

        <!-- Metadata row -->
        <div class="flex items-center justify-between text-xs text-slate-400 py-3 border-y border-slate-800/80 my-3 flex-wrap gap-2">
            <div class="flex items-center gap-2">
                <img src="{{ $material->user->avatar_url }}" alt="{{ $material->user->name }}" class="w-6 h-6 rounded-full">
                <span>By <strong class="text-slate-200">{{ $material->user->name }}</strong></span>
                <span class="px-2 py-0.5 rounded text-[10px] bg-slate-800 text-slate-300 font-medium">
                    {{ ucfirst($material->user->role) }}
                </span>
            </div>

            <div class="flex items-center gap-3 text-[11px]">
                <span><i class="fa-regular fa-eye mr-1 text-slate-500"></i>{{ $material->views_count }} views</span>
                <span><i class="fa-solid fa-download mr-1 text-slate-500"></i>{{ $material->downloads_count }} downloads</span>
                <span><i class="fa-solid fa-file-lines mr-1 text-slate-500"></i>{{ $material->formatted_file_size }}</span>
            </div>
        </div>

        <!-- In-App Document Viewer (SRS Diagram 3.1.2 & FR008) -->
        <div class="mt-4 mb-5 rounded-2xl overflow-hidden border border-slate-700/80 bg-slate-950">
            <div class="bg-slate-900 px-3.5 py-2 border-b border-slate-800 flex items-center justify-between text-xs text-slate-400">
                <span class="font-semibold text-slate-300 flex items-center gap-2">
                    <i class="fa-solid fa-file-pdf text-red-400"></i> {{ $material->file_name }}
                </span>
                <a href="{{ asset('storage/' . $material->file_path) }}" target="_blank" class="text-orange-400 hover:text-orange-300 text-[11px] font-medium">
                    Open in New Tab <i class="fa-solid fa-arrow-up-right-from-square text-[9px] ml-1"></i>
                </a>
            </div>

            @if(in_array($material->file_type, ['jpg', 'jpeg', 'png', 'webp']))
                <!-- Image Viewer -->
                <div class="p-4 flex items-center justify-center bg-slate-950 min-h-[300px]">
                    <img src="{{ asset('storage/' . $material->file_path) }}" alt="{{ $material->title }}" class="max-h-[500px] w-auto rounded-lg shadow-md object-contain">
                </div>
            @else
                <!-- PDF / Document Viewer Preview iframe -->
                <div class="w-full h-[460px] bg-slate-900">
                    <iframe src="{{ asset('storage/' . $material->file_path) }}#toolbar=0" class="w-full h-full border-0"></iframe>
                </div>
            @endif
        </div>

        <!-- Feedback and Evaluation Container (SRS Diagram 3.1.2 & 3.3.1) -->
        <div class="bg-gradient-to-r from-amber-950/40 via-orange-950/30 to-amber-950/40 border border-orange-500/30 rounded-2xl p-4 mt-6">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-10 h-10 rounded-full bg-amber-400/20 border border-amber-400/50 flex items-center justify-center text-amber-300 font-black text-sm">
                        {{ $material->average_rating > 0 ? number_format($material->average_rating, 1) : '5.0' }}
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white leading-tight">Feedback & Evaluation</h3>
                        <div class="flex items-center text-amber-400 text-xs gap-1 mt-0.5">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa-solid fa-star {{ $i <= round($material->average_rating) ? 'text-amber-400' : 'text-slate-600' }} text-[11px]"></i>
                            @endfor
                            <span class="text-[11px] text-slate-300 ml-1">({{ $material->reviews->count() }} reviews)</span>
                        </div>
                    </div>
                </div>

                <!-- Leave Review Button (SRS Diagram 3.1.2: Background #DA7610) -->
                @auth
                    @if(Auth::user()->canRateOrReview())
                        <button type="button" onclick="document.getElementById('review-modal').classList.remove('hidden')"
                            class="px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-orange-600 hover:bg-orange-500 border border-orange-400/30 shadow-md transition">
                            Leave Review
                        </button>
                    @else
                        <span class="text-[11px] text-purple-300 bg-purple-950/60 px-2.5 py-1 rounded-lg border border-purple-800">
                            Alumni View Only
                        </span>
                    @endif
                @endauth
            </div>

            <!-- Recent Reviews snippet (Diagram 3.1.2 & Diagram 3.3.2) -->
            <div class="space-y-2 mt-3 pt-3 border-t border-orange-500/20">
                @forelse($material->reviews->take(2) as $review)
                    <div class="bg-slate-900/80 rounded-xl p-2.5 border border-slate-800/80 text-xs">
                        <div class="flex items-center justify-between text-[11px] mb-1">
                            <span class="font-bold text-orange-300">{{ $review->user->name }}</span>
                            <span class="text-slate-500">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-slate-200">{{ $review->comment }}</p>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 italic">No reviews submitted yet. Be the first to evaluate this material!</p>
                @endforelse
            </div>

            <div class="text-right mt-3">
                <a href="{{ route('materials.feedback', $material) }}" class="text-xs font-semibold text-orange-400 hover:text-orange-300">
                    See more reviews & star breakdown <i class="fa-solid fa-arrow-right text-[10px] ml-1"></i>
                </a>
            </div>
        </div>

    </div>
</div>

<!-- Share Modal (SRS Diagram 3.1.3 Screen Flow Diagram For Share) -->
<div id="share-modal" class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="w-full max-w-sm bg-slate-900 border border-slate-800 rounded-3xl p-5 shadow-2xl relative text-center">
        <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-800">
            <h3 class="text-sm font-bold text-white">Share Learning Material</h3>
            <button type="button" onclick="document.getElementById('share-modal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <p class="text-xs text-slate-400 mb-4 text-left">
            Share <strong class="text-white">{{ $material->title }}</strong> with your classmates or send directly into chat.
        </p>

        <!-- Copy Link (SRS Diagram 3.1.3: COPY LINK) -->
        <div class="mb-5 text-left">
            <label class="block text-xs font-semibold text-slate-300 mb-1">Shareable Link</label>
            <div class="flex gap-2">
                <input type="text" id="share-link-input" readonly value="{{ url()->current() }}"
                    class="flex-1 px-3 py-2 bg-slate-950 border border-slate-700 rounded-xl text-xs text-slate-300 select-all">
                <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('share-link-input').value); alert('Link copied to clipboard!');"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold text-white gradient-orange-btn whitespace-nowrap">
                    Copy Link
                </button>
            </div>
        </div>

        <!-- Search Member & Send in Chatbox (SRS Diagram 3.1.3: SEARCH MEMBER) -->
        <div class="text-left">
            <label class="block text-xs font-semibold text-slate-300 mb-2">Send in Chatbox to Member:</label>
            <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
                @foreach($shareUsers as $shareUser)
                    <form action="{{ route('materials.share-chat', $material) }}" method="POST">
                        @csrf
                        <input type="hidden" name="recipient_id" value="{{ $shareUser->id }}">
                        <button type="submit"
                            class="w-full p-2 rounded-xl bg-slate-800/80 hover:bg-slate-700 border border-slate-700/80 flex items-center justify-between text-xs text-slate-200 transition">
                            <div class="flex items-center gap-2 truncate">
                                <img src="{{ $shareUser->avatar_url }}" alt="{{ $shareUser->name }}" class="w-6 h-6 rounded-full">
                                <span class="truncate font-medium">{{ $shareUser->name }}</span>
                            </div>
                            <span class="text-[10px] font-bold text-orange-400 bg-orange-950/60 px-2 py-0.5 rounded-md border border-orange-800/40">
                                Send
                            </span>
                        </button>
                    </form>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Rate and Review Modal (SRS Diagram 3.3.3) -->
<div id="review-modal" class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="w-full max-w-sm bg-slate-900 border border-slate-800 rounded-3xl p-5 shadow-2xl relative">
        <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-800">
            <h3 class="text-sm font-bold text-white">Rate and Review</h3>
            <button type="button" onclick="document.getElementById('review-modal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('materials.reviews.store', $material) }}" method="POST" class="space-y-4">
            @csrf

            <!-- Interactive Star Rating (Diagram 3.3.3) -->
            <div class="text-center">
                <span class="text-xs text-slate-400 block mb-2 font-medium">Your Rating (1 to 5 Stars)</span>
                <div class="flex justify-center gap-2 text-2xl text-amber-400 cursor-pointer" id="star-rating-box">
                    @for($s = 1; $s <= 5; $s++)
                        <i class="fa-solid fa-star star-btn text-slate-600 hover:text-amber-400 transition" data-rating="{{ $s }}" onclick="setStarRating({{ $s }})"></i>
                    @endfor
                </div>
                <input type="hidden" name="rating" id="rating-input" value="{{ $userRating ? $userRating->rating : 5 }}" required>
            </div>

            <!-- Write a Review (Diagram 3.3.3) -->
            <div>
                <label for="review-comment" class="block text-xs font-semibold text-slate-300 mb-1">Write a review...</label>
                <textarea id="review-comment" name="comment" rows="3" required
                    placeholder="Share feedback on clarity, exam relevance, completeness..."
                    class="w-full px-3 py-2 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-orange-500"></textarea>
                <span class="text-[10px] text-slate-500 block mt-1">Academic feedback only. Offensive language is automatically filtered.</span>
            </div>

            <!-- Submit Button (Diagram 3.3.3: Submit button with #DA7610) -->
            <button type="submit" class="w-full py-3 px-4 font-bold text-white rounded-xl gradient-orange-btn">
                Submit Review
            </button>
        </form>
    </div>
</div>

<script>
    function setStarRating(rating) {
        document.getElementById('rating-input').value = rating;
        const stars = document.querySelectorAll('#star-rating-box .star-btn');
        stars.forEach((star, index) => {
            if (index < rating) {
                star.classList.remove('text-slate-600');
                star.classList.add('text-amber-400');
            } else {
                star.classList.remove('text-amber-400');
                star.classList.add('text-slate-600');
            }
        });
    }

    // Initialize with 5 stars
    document.addEventListener('DOMContentLoaded', function() {
        const current = parseInt(document.getElementById('rating-input').value) || 5;
        setStarRating(current);
    });
</script>
@endsection
