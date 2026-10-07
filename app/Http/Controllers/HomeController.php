<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\LearningMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the IlmuHub Home Dashboard (SRS Diagram 3.8).
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        // Get recent and popular materials
        $recentMaterials = LearningMaterial::with(['user', 'ratings'])
            ->latest()
            ->take(6)
            ->get();

        $popularMaterials = LearningMaterial::with(['user', 'ratings'])
            ->orderByDesc('downloads_count')
            ->take(6)
            ->get();

        // Available course codes for quick filter chips
        $popularCourses = LearningMaterial::select('course_code')
            ->distinct()
            ->take(5)
            ->pluck('course_code');

        // Unread message count
        $unreadMessagesCount = 0;
        if ($user) {
            $unreadMessagesCount = Conversation::where(function ($q) use ($user) {
                $q->where('user_one_id', $user->id)
                    ->orWhere('user_two_id', $user->id);
            })->get()->sum(function ($conv) use ($user) {
                return $conv->unreadCountFor($user->id);
            });
        }

        // Notifications
        $notifications = $user ? $user->notifications()->take(3)->get() : collect();

        return view('home', compact(
            'user',
            'recentMaterials',
            'popularMaterials',
            'popularCourses',
            'unreadMessagesCount',
            'notifications'
        ));
    }
}
