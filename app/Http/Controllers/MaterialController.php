<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Conversation;
use App\Models\LearningMaterial;
use App\Models\MaterialDownload;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MaterialController extends Controller
{
    /**
     * Search screen handler: renders Pre-Search or Post-Search based on query presence (Diagram 3.2.2 & 3.2.3).
     */
    public function search(Request $request): View
    {
        $hasSearch = $request->hasAny(['query', 'title', 'course_code', 'faculty', 'semester', 'date_published']);

        if (! $hasSearch) {
            // Render Pre-Search screen (Diagram 3.2.2)
            $courseCodes = LearningMaterial::select('course_code')->distinct()->pluck('course_code');
            $faculties = LearningMaterial::select('faculty')->whereNotNull('faculty')->distinct()->pluck('faculty');

            return view('materials.pre-search', compact('courseCodes', 'faculties'));
        }

        // Render Post-Search screen (Diagram 3.2.3)
        $materials = LearningMaterial::query()
            ->search($request->all())
            ->with(['user', 'ratings'])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $searchQuery = $request->input('query', $request->input('title', $request->input('course_code', '')));

        return view('materials.post-search', compact('materials', 'searchQuery'));
    }

    /**
     * View Study Material in-app screen (SRS Diagram 3.1.2 & FR008).
     */
    public function show(LearningMaterial $material): View
    {
        // Increment view count
        $material->increment('views_count');

        $material->load([
            'user',
            'ratings',
            'reviews.user',
        ]);

        $user = Auth::user();
        $userRating = $user ? $material->ratings()->where('user_id', $user->id)->first() : null;
        $hasDownloaded = $user ? $material->downloads()->where('user_id', $user->id)->exists() : false;

        // Other available users for chat share dialog (Diagram 3.1.3)
        $shareUsers = $user ? User::where('id', '!=', $user->id)->take(6)->get() : collect();

        return view('materials.show', compact('material', 'userRating', 'hasDownloaded', 'shareUsers'));
    }

    /**
     * Download study material file to user's device (SRS FR007, UC007).
     */
    public function download(LearningMaterial $material): BinaryFileResponse|RedirectResponse
    {
        $user = Auth::user();

        // Increment download count
        $material->increment('downloads_count');

        // Record download history
        if ($user) {
            MaterialDownload::create([
                'user_id' => $user->id,
                'material_id' => $material->id,
                'ip_address' => request()->ip(),
            ]);
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($material->file_path)) {
            return back()->withErrors(['file' => 'The requested file could not be found on storage.']);
        }

        return response()->download($disk->path($material->file_path), $material->file_name);
    }

    /**
     * MyFiles screen (SRS Diagram 3.1.4, 3.1.5).
     */
    public function myFiles(): View
    {
        $user = Auth::user();

        // User's downloaded materials
        $downloadedMaterials = $user->downloadedMaterials()
            ->with('user')
            ->orderByPivot('created_at', 'desc')
            ->distinct()
            ->take(8)
            ->get();

        // User's own uploads
        $uploadedMaterials = $user->materials()
            ->with('ratings')
            ->latest()
            ->get();

        return view('materials.my-files', compact('user', 'downloadedMaterials', 'uploadedMaterials'));
    }

    /**
     * Upload new learning content (SRS FR004, UC004).
     */
    public function upload(Request $request): RedirectResponse
    {
        $user = Auth::user();

        // Check user role permission (Table 2.2: only Senior, Alumni, or Admin can upload)
        if (! $user->canUpload()) {
            return back()->withErrors(['upload' => 'Junior users (Semester below 5) can view, search, and download materials. Uploading is reserved for Senior students and Alumni.']);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'course_code' => ['required', 'string', 'max:50'],
            'topic' => ['nullable', 'string', 'max:255'],
            'semester' => ['nullable', 'string', 'max:50'],
            'faculty' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'file' => [
                'required',
                'file',
                'max:51200', // 50MB per CR004
                'mimes:pdf,ppt,pptx,doc,docx,jpg,jpeg,png',
            ],
        ], [
            'file.max' => 'The uploaded file must not exceed 50MB (Constraint CR004).',
            'file.mimes' => 'Approved file formats are PDF, PPT/PPTX, DOC/DOCX, and images (JPG, PNG).',
        ]);

        $uploadedFile = $request->file('file');
        $fileName = $uploadedFile->getClientOriginalName();
        $fileType = strtolower($uploadedFile->getClientOriginalExtension());
        $fileSize = $uploadedFile->getSize();

        // Store file securely in materials folder
        $filePath = $uploadedFile->store('materials', 'public');

        $material = LearningMaterial::create([
            'user_id' => $user->id,
            'title' => $validated['title'],
            'course_code' => strtoupper(trim($validated['course_code'])),
            'topic' => $validated['topic'] ?? $validated['title'],
            'semester' => $validated['semester'] ?? ($user->semester ? 'Semester '.$user->semester : null),
            'faculty' => $validated['faculty'] ?? $user->faculty,
            'description' => $validated['description'],
            'file_path' => $filePath,
            'file_name' => $fileName,
            'file_type' => $fileType,
            'file_size' => $fileSize,
        ]);

        // Broadcast notification to peers
        $peers = User::where('id', '!=', $user->id)->take(5)->get();
        foreach ($peers as $peer) {
            Notification::create([
                'user_id' => $peer->id,
                'title' => 'New '.$material->course_code.' notes added',
                'message' => $user->name.' uploaded new notes: '.$material->title,
                'type' => 'new_material',
                'link' => route('materials.show', $material),
            ]);
        }

        return redirect()->route('materials.my-files')->with('success', 'Learning material "'.$material->title.'" uploaded successfully!');
    }

    /**
     * Delete learning content (SRS FR006, UC006).
     */
    public function destroy(LearningMaterial $material): RedirectResponse
    {
        $user = Auth::user();

        // Check delete authorization
        if (! $user->canDeleteMaterial($material)) {
            return back()->withErrors(['delete' => 'You are not authorized to delete this material. Only the original uploader or admin can delete.']);
        }

        // Delete file from storage
        if (Storage::disk('public')->exists($material->file_path)) {
            Storage::disk('public')->delete($material->file_path);
        }

        $materialTitle = $material->title;
        $material->delete();

        return redirect()->route('materials.my-files')->with('success', "Material '{$materialTitle}' has been successfully deleted.");
    }

    /**
     * Multi-select delete or action (SRS Diagram 3.1.5 Select Screen).
     */
    public function bulkAction(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $action = $request->input('action');
        $ids = $request->input('material_ids', []);

        if (empty($ids)) {
            return back()->with('warning', 'Please select at least one material.');
        }

        if ($action === 'delete') {
            $materials = LearningMaterial::whereIn('id', $ids)->get();
            $deletedCount = 0;

            foreach ($materials as $material) {
                if ($user->canDeleteMaterial($material)) {
                    if (Storage::disk('public')->exists($material->file_path)) {
                        Storage::disk('public')->delete($material->file_path);
                    }
                    $material->delete();
                    $deletedCount++;
                }
            }

            return back()->with('success', "Successfully deleted {$deletedCount} selected material(s).");
        }

        return back();
    }

    /**
     * Share material directly to a user in Chatbox (SRS Diagram 3.1.3 & UC005).
     */
    public function shareToChat(Request $request, LearningMaterial $material): RedirectResponse|JsonResponse
    {
        $request->validate([
            'recipient_id' => ['required', 'exists:users,id'],
        ]);

        $currentUser = Auth::user();
        $recipientId = (int) $request->recipient_id;

        if ($recipientId === $currentUser->id) {
            return back()->withErrors(['recipient' => 'You cannot share materials to yourself.']);
        }

        $conversation = Conversation::findOrCreateBetween($currentUser->id, $recipientId);

        ChatMessage::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $currentUser->id,
            'receiver_id' => $recipientId,
            'message' => 'Shared learning material: '.$material->title.' ('.$material->course_code.')',
            'shared_material_id' => $material->id,
        ]);

        $conversation->update(['last_message_at' => now()]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Material shared to chat successfully!',
                'redirect' => route('chat.show', $conversation),
            ]);
        }

        return redirect()->route('chat.show', $conversation)->with('success', 'Shared material to conversation!');
    }
}
