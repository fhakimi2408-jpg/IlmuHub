<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ChatController extends Controller
{
    /**
     * Display Chatbox home screen (SRS Diagram 3.4.1 & 3.4.2).
     */
    public function index(Request $request): View
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();

        // System notifications for the top notifications bar (Diagram 3.4.2)
        $notifications = $currentUser->notifications()->take(5)->get();

        // Conversations query
        $conversations = Conversation::where('user_one_id', $currentUser->id)
            ->orWhere('user_two_id', $currentUser->id)
            ->with(['userOne', 'userTwo', 'latestMessage'])
            ->orderByDesc('last_message_at')
            ->get();

        // Search members functionality (Diagram 3.1.3 & Diagram 3.4.2)
        $searchMember = $request->input('search_member');
        $allUsers = null;
        if ($searchMember) {
            $allUsers = User::where('id', '!=', $currentUser->id)
                ->where(function ($q) use ($searchMember) {
                    $q->whereLike('name', "%{$searchMember}%", caseSensitive: false)
                        ->orWhereLike('username', "%{$searchMember}%", caseSensitive: false)
                        ->orWhereLike('email', "%{$searchMember}%", caseSensitive: false);
                })
                ->take(10)
                ->get();
        }

        return view('chat.index', compact('currentUser', 'conversations', 'notifications', 'allUsers', 'searchMember'));
    }

    /**
     * Start conversation with specific user.
     */
    public function startWith(User $user): RedirectResponse
    {
        $currentUser = Auth::user();

        if ($user->id === $currentUser->id) {
            return redirect()->route('chat.index');
        }

        $conversation = Conversation::findOrCreateBetween($currentUser->id, $user->id);

        return redirect()->route('chat.show', $conversation);
    }

    /**
     * Display conversation message thread (SRS Diagram 3.4.3).
     */
    public function show(Conversation $conversation): View|RedirectResponse
    {
        $currentUser = Auth::user();

        // Ensure user is part of the conversation
        if ($conversation->user_one_id !== $currentUser->id && $conversation->user_two_id !== $currentUser->id) {
            abort(403, 'Unauthorized conversation access.');
        }

        // Mark incoming messages as read (SRS Table 3.15 step 6)
        $conversation->messages()
            ->where('receiver_id', $currentUser->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        $otherUser = $conversation->getOtherUser($currentUser);

        $messages = $conversation->messages()
            ->with(['sender', 'sharedMaterial'])
            ->orderBy('created_at', 'asc')
            ->get();

        return view('chat.show', compact('conversation', 'otherUser', 'currentUser', 'messages'));
    }

    /**
     * Send chat message (SRS FR013, UC013).
     */
    public function sendMessage(Request $request, Conversation $conversation): RedirectResponse|JsonResponse
    {
        $currentUser = Auth::user();

        if ($conversation->user_one_id !== $currentUser->id && $conversation->user_two_id !== $currentUser->id) {
            abort(403);
        }

        $request->validate([
            'message' => ['nullable', 'string', 'max:5000'],
            'attachment' => ['nullable', 'file', 'max:51200', 'mimes:pdf,doc,docx,jpg,jpeg,png'],
        ], [
            'attachment.mimes' => 'File attachments must be PDF, DOC, JPG, or PNG (Constraint Table 3.14).',
            'attachment.max' => 'File attachment must not exceed 50MB.',
        ]);

        if (empty(trim((string) $request->message)) && ! $request->hasFile('attachment')) {
            return back()->withErrors(['message' => 'Please enter a message or select an attachment.']);
        }

        $otherUser = $conversation->getOtherUser($currentUser);

        $attachmentPath = null;
        $attachmentName = null;
        $attachmentType = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentName = $file->getClientOriginalName();
            $attachmentType = strtolower($file->getClientOriginalExtension());
            $attachmentPath = $file->store('chat_attachments', 'public');
        }

        $message = ChatMessage::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $currentUser->id,
            'receiver_id' => $otherUser->id,
            'message' => $request->message ? trim($request->message) : null,
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
            'attachment_type' => $attachmentType,
        ]);

        $conversation->update(['last_message_at' => now()]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message->load('sharedMaterial'),
            ]);
        }

        return redirect()->route('chat.show', $conversation);
    }

    /**
     * Poll endpoint for new chat messages.
     */
    public function poll(Conversation $conversation, Request $request): JsonResponse
    {
        $currentUser = Auth::user();
        $lastId = (int) $request->input('last_id', 0);

        $messages = $conversation->messages()
            ->where('id', '>', $lastId)
            ->with(['sender', 'sharedMaterial'])
            ->orderBy('id', 'asc')
            ->get();

        // Mark incoming messages as read
        $conversation->messages()
            ->where('receiver_id', $currentUser->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return response()->json([
            'messages' => $messages,
        ]);
    }

    /**
     * Clear chat history (SRS Activity Diagram 3.6.1.15).
     */
    public function clearHistory(Conversation $conversation): RedirectResponse
    {
        $currentUser = Auth::user();

        if ($conversation->user_one_id !== $currentUser->id && $conversation->user_two_id !== $currentUser->id) {
            abort(403);
        }

        // Delete messages in this conversation
        $conversation->messages()->delete();

        return redirect()->route('chat.show', $conversation)->with('success', 'Conversation history cleared.');
    }
}
