<?php

namespace App\Http\Controllers;

use App\Models\LearningMaterial;
use App\Models\MaterialRating;
use App\Models\MaterialReview;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReviewController extends Controller
{
    /**
     * Prohibited words list for content moderation (SRS Diagram 3.6.1.10 & Table 3.12).
     */
    protected array $prohibitedWords = [
        'bodoh', 'babi', 'anjing', 'sial', 'bangsat', 'puki', 'pantat', 'fak', 'fuck', 'shit', 'bastard', 'bitch', 'asshole', 'dick', 'idiot', 'stupid', 'scam', 'hate',
    ];

    /**
     * Rate and Review a study material (SRS FR010, FR011, UC010, UC011).
     */
    public function store(Request $request, LearningMaterial $material): RedirectResponse|JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Check if user is allowed to rate/review (Junior and Senior only per Table 2.2)
        if (! $user->canRateOrReview()) {
            return back()->withErrors(['review' => 'Alumni accounts have read and upload privileges. Rating and reviewing are reserved for currently enrolled students.']);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        // Profanity & offensive words moderation check (SRS Activity Diagram 3.6.1.10)
        if (! empty($validated['comment'])) {
            $normalizedComment = strtolower($validated['comment']);
            foreach ($this->prohibitedWords as $word) {
                if (preg_match('/\b'.preg_quote($word, '/').'\b/i', $normalizedComment)) {
                    return back()->withInput()->withErrors([
                        'comment' => 'Review contains prohibited language flagged by system. Please maintain academic etiquette and constructive feedback.',
                    ]);
                }
            }
        }

        // Save or update user rating (Constraint: one rating per user per material)
        MaterialRating::updateOrCreate(
            ['user_id' => $user->id, 'material_id' => $material->id],
            ['rating' => $validated['rating']]
        );

        // Save review text if provided
        if (! empty($validated['comment'])) {
            MaterialReview::create([
                'user_id' => $user->id,
                'material_id' => $material->id,
                'comment' => trim($validated['comment']),
                'helpful_votes' => 0,
            ]);
        }

        return redirect()->route('materials.show', $material)->with('success', 'Thank you! Your rating and review have been submitted successfully.');
    }

    /**
     * View dedicated Feedback & Evaluation page (SRS Diagram 3.3.2).
     */
    public function index(LearningMaterial $material): View
    {
        $material->load(['ratings', 'reviews.user']);

        return view('materials.feedback', compact('material'));
    }

    /**
     * Vote a review as helpful (SRS Table 3.13: Helpful votes affect review sorting).
     */
    public function voteHelpful(MaterialReview $review): JsonResponse|RedirectResponse
    {
        $review->increment('helpful_votes');

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'helpful_votes' => $review->helpful_votes,
            ]);
        }

        return back()->with('success', 'Marked review as helpful!');
    }
}
