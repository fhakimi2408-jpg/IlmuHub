@extends('layouts.app')

@section('title', 'Inbox & Chatbox')

@section('content')
<div class="max-w-xl mx-auto space-y-4 pb-8">

    <!-- Header & Search Member (SRS Diagram 3.4.2) -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-4 shadow-md">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-base font-extrabold text-white flex items-center gap-2">
                <i class="fa-solid fa-comment-dots text-orange-500"></i> Inbox & Chatbox
            </h2>
            <button type="button" onclick="document.getElementById('search-member-box').classList.toggle('hidden')"
                class="p-2 text-slate-400 hover:text-orange-400 hover:bg-slate-800 rounded-xl transition" title="Search Member">
                <i class="fa-solid fa-user-plus text-sm"></i>
            </button>
        </div>

        <!-- Search Member Input Form -->
        <form action="{{ route('chat.index') }}" method="GET" id="search-member-box" class="{{ $searchMember ? '' : 'hidden' }} mt-2">
            <div class="flex gap-2">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                    <input type="text" name="search_member" value="{{ $searchMember }}" placeholder="Search students or alumni to chat..."
                        class="w-full pl-8 pr-3 py-2 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-orange-500">
                </div>
                <button type="submit" class="px-3.5 py-2 font-bold text-xs text-white gradient-orange-btn rounded-xl whitespace-nowrap">
                    Find
                </button>
            </div>
        </form>

        <!-- Search Results for Members -->
        @if($allUsers !== null)
            <div class="mt-3 pt-3 border-t border-slate-800 space-y-1.5">
                <span class="text-[11px] font-bold text-slate-400 uppercase">Search Results:</span>
                @forelse($allUsers as $u)
                    <div class="flex items-center justify-between p-2 rounded-xl bg-slate-800/60 border border-slate-700/60">
                        <div class="flex items-center gap-2">
                            <img src="{{ $u->avatar_url }}" alt="{{ $u->name }}" class="w-7 h-7 rounded-full">
                            <div>
                                <span class="text-xs font-bold text-white block">{{ $u->name }}</span>
                                <span class="text-[10px] text-slate-400">{{ '@' . $u->username }} • {{ ucfirst($u->role) }}</span>
                            </div>
                        </div>
                        <a href="{{ route('chat.start', $u) }}" class="px-3 py-1 bg-orange-600 hover:bg-orange-500 text-white rounded-lg text-xs font-semibold">
                            Message
                        </a>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 italic">No users found.</p>
                @endforelse
            </div>
        @endif
    </div>

    <!-- 1. Notification Card (SRS Diagram 3.4.2: Notification) -->
    <div class="bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800 rounded-3xl p-4 shadow-xl">
        <div class="flex items-center justify-between mb-2.5">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-bell text-xs text-orange-400"></i>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-300">Notifications</h3>
            </div>
            <span class="text-[10px] text-slate-400">Recent Alerts</span>
        </div>

        <div class="space-y-2">
            @forelse($notifications as $notif)
                <div class="bg-slate-900/90 rounded-xl p-2.5 border border-slate-800 flex items-start gap-2.5">
                    <div class="w-6 h-6 rounded-full {{ $notif->type === 'download' ? 'bg-sky-950 text-sky-400' : 'bg-orange-950 text-orange-400' }} flex items-center justify-center shrink-0 text-[10px] mt-0.5">
                        <i class="fa-solid {{ $notif->type === 'download' ? 'fa-download' : 'fa-note-sticky' }}"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-xs font-bold text-white">{{ $notif->title }}</h4>
                        <p class="text-[11px] text-slate-400 truncate">{{ $notif->message }}</p>
                    </div>
                    @if($notif->link)
                        <a href="{{ $notif->link }}" class="text-[10px] text-orange-400 hover:text-orange-300 font-semibold shrink-0">
                            View
                        </a>
                    @endif
                </div>
            @empty
                <p class="text-xs text-slate-400 italic text-center py-2">No new notifications.</p>
            @endforelse
        </div>
    </div>

    <!-- 2. Chatbox / Conversations List (SRS Diagram 3.4.2: Chatbox) -->
    <div class="bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800 rounded-3xl p-4 shadow-xl">
        <div class="flex items-center justify-between mb-3 px-1">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-comments text-xs text-sky-400"></i>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-300">Active Conversations</h3>
            </div>
            <span class="text-[11px] text-slate-400">{{ $conversations->count() }} active</span>
        </div>

        <div class="space-y-2">
            @forelse($conversations as $conv)
                @php
                    $other = $conv->getOtherUser($currentUser);
                    $unread = $conv->unreadCountFor($currentUser->id);
                    $latest = $conv->latestMessage;
                @endphp
                <a href="{{ route('chat.show', $conv) }}"
                    class="block bg-slate-900/90 hover:bg-slate-800/80 rounded-2xl p-3 border border-slate-800/90 hover:border-orange-500/40 transition group">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 min-w-0">
                            <!-- Avatar with Online Status Indicator -->
                            <div class="relative shrink-0">
                                <img src="{{ $other->avatar_url }}" alt="{{ $other->name }}" class="w-10 h-10 rounded-full object-cover">
                                <span class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-emerald-500 border-2 border-slate-900"></span>
                            </div>

                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <h4 class="text-xs sm:text-sm font-bold text-white group-hover:text-orange-400 transition truncate">
                                        {{ $other->name }}
                                    </h4>
                                    <span class="text-[10px] text-slate-400 shrink-0">
                                        ({{ $other->status_message ?? 'Active recently' }})
                                    </span>
                                </div>
                                <p class="text-xs text-slate-400 truncate mt-0.5">
                                    @if($latest)
                                        @if($latest->sender_id === $currentUser->id)
                                            <span class="text-orange-400">You: </span>
                                        @endif
                                        {{ $latest->message ?? ($latest->attachment_name ? 'Sent an attachment' : 'Shared learning material') }}
                                    @else
                                        <span class="italic text-slate-500">Start a new conversation</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-col items-end gap-1.5 shrink-0 ml-2">
                            <span class="text-[10px] text-slate-500">
                                {{ $conv->last_message_at ? $conv->last_message_at->diffForHumans() : '' }}
                            </span>
                            @if($unread > 0)
                                <span class="bg-orange-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">
                                    {{ $unread }} new
                                </span>
                            @endif
                        </div>
                    </div>
                </a>
            @empty
                <div class="text-center py-8">
                    <i class="fa-regular fa-comments text-3xl text-slate-600 mb-2 block"></i>
                    <p class="text-xs text-slate-400 mb-3">No conversations started yet.</p>
                    <button type="button" onclick="document.getElementById('search-member-box').classList.remove('hidden')"
                        class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-orange-400 rounded-xl text-xs font-semibold border border-slate-700">
                        Find Classmates to Chat
                    </button>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
