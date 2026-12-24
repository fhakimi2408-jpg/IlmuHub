@extends('layouts.app')

@section('title', 'Inbox & Chatbox')
@section('subtitle', 'Connect with senior peers, discuss study materials, and check notifications')

@section('content')
<div class="max-w-4xl space-y-6 animate-fade-in pb-8">

    <!-- ═══ INBOX TOP SEARCH & ACTION BAR ═══ -->
    <div class="glass-card rounded-3xl p-5 border border-slate-800/80 shadow-xl">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3 w-full sm:w-auto">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-orange-500 to-amber-400 flex items-center justify-center text-white text-lg shadow-md shadow-orange-500/20 shrink-0">
                    <i class="fa-solid fa-comments"></i>
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-black text-white leading-tight">Student Inbox</h2>
                    <p class="text-xs text-slate-400">Direct peer messages & notifications</p>
                </div>
            </div>

            <!-- Find member search toggle -->
            <form action="{{ route('chat.index') }}" method="GET" class="w-full sm:w-auto flex-1 max-w-md flex gap-2">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                    <input type="text" name="search_member" value="{{ $searchMember }}" placeholder="Search students or senior tutors..."
                        class="w-full pl-9 pr-3.5 py-2.5 bg-slate-950/80 border border-slate-700/80 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 transition">
                </div>
                <button type="submit" class="px-4 py-2.5 rounded-xl font-bold text-xs text-white gradient-orange-btn whitespace-nowrap shadow-sm">
                    Find
                </button>
            </form>
        </div>

        <!-- Search Results Panel (if search active) -->
        @if($allUsers !== null)
            <div class="mt-4 pt-4 border-t border-slate-800/80 space-y-2">
                <div class="flex items-center justify-between text-xs font-bold text-slate-400 px-1">
                    <span>Search Results ({{ $allUsers->count() }} found)</span>
                    <a href="{{ route('chat.index') }}" class="text-orange-400 hover:text-orange-300">Clear Search</a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 max-h-60 overflow-y-auto pr-1">
                    @forelse($allUsers as $u)
                        <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-900/90 border border-slate-800 hover:border-slate-700 transition">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="{{ $u->avatar_url }}" alt="{{ $u->name }}" class="w-9 h-9 rounded-full object-cover shrink-0">
                                <div class="min-w-0">
                                    <span class="text-xs font-bold text-white block truncate">{{ $u->name }}</span>
                                    <span class="text-[10px] text-slate-400 capitalize">{{ '@' . $u->username }} • {{ $u->role }}</span>
                                </div>
                            </div>
                            <a href="{{ route('chat.start', $u) }}" class="px-3 py-1.5 bg-orange-600 hover:bg-orange-500 text-white rounded-xl text-xs font-bold transition shrink-0 ml-2">
                                Message
                            </a>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 italic py-3 text-center col-span-full">No students found matching your search.</p>
                    @endforelse
                </div>
            </div>
        @endif
    </div>

    <!-- ═══ TWO-COLUMN LAYOUT (NOTIFICATIONS & CONVERSATIONS) ═══ -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- ── Left Column: System & Material Notifications ── -->
        <div class="lg:col-span-1 space-y-3">
            <div class="flex items-center justify-between px-1">
                <h3 class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-300 flex items-center gap-2">
                    <i class="fa-solid fa-bell text-orange-400"></i>
                    <span>Activity Alerts</span>
                </h3>
                <span class="text-[11px] text-slate-400">{{ $notifications->count() }} new</span>
            </div>

            <div class="space-y-2.5">
                @forelse($notifications as $notif)
                    <div class="bg-gradient-to-br from-slate-900/90 to-slate-950 border border-slate-800/80 rounded-2xl p-3.5 shadow-md flex items-start gap-3 hover:border-slate-700 transition">
                        <div class="w-8 h-8 rounded-xl {{ $notif->type === 'download' ? 'bg-sky-950/80 text-sky-400 border border-sky-800/60' : 'bg-orange-950/80 text-orange-400 border border-orange-800/60' }} flex items-center justify-center shrink-0 text-xs mt-0.5">
                            <i class="fa-solid {{ $notif->type === 'download' ? 'fa-cloud-arrow-down' : 'fa-note-sticky' }}"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-xs font-bold text-white">{{ $notif->title }}</h4>
                            <p class="text-[11px] text-slate-400 mt-0.5 line-clamp-2 leading-relaxed">{{ $notif->message }}</p>
                            @if($notif->link)
                                <a href="{{ $notif->link }}" class="text-[11px] text-orange-400 hover:text-orange-300 font-bold inline-flex items-center gap-1 mt-1.5">
                                    <span>View Resource</span>
                                    <i class="fa-solid fa-arrow-right text-[9px]"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center bg-slate-900/40 rounded-2xl border border-slate-800/60">
                        <i class="fa-regular fa-bell text-slate-600 text-xl mb-1.5 block"></i>
                        <p class="text-xs text-slate-400">No new alerts.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- ── Right Column: Active Peer Conversations ── -->
        <div class="lg:col-span-2 space-y-3">
            <div class="flex items-center justify-between px-1">
                <h3 class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-300 flex items-center gap-2">
                    <i class="fa-solid fa-comment-dots text-sky-400"></i>
                    <span>Conversations</span>
                </h3>
                <span class="text-[11px] text-slate-400">{{ $conversations->count() }} active chat threads</span>
            </div>

            <div class="space-y-2.5">
                @forelse($conversations as $conv)
                    @php
                        $other = $conv->getOtherUser($currentUser);
                        $unread = $conv->unreadCountFor($currentUser->id);
                        $latest = $conv->latestMessage;
                    @endphp
                    @if($other)
                    <a href="{{ route('chat.show', $conv) }}"
                        class="block bg-gradient-to-r from-slate-900/90 via-slate-900/95 to-slate-950 hover:from-slate-850 hover:to-slate-900 rounded-2xl p-4 border {{ $unread > 0 ? 'border-orange-500/50 shadow-orange-500/5' : 'border-slate-800/80' }} hover:border-orange-500/40 transition-all duration-200 shadow-lg group">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <!-- Avatar with Online Badge -->
                                <div class="relative shrink-0">
                                    <img src="{{ $other->avatar_url }}" alt="{{ $other->name }}" class="w-12 h-12 rounded-2xl object-cover ring-2 ring-slate-800 group-hover:ring-orange-500/40 transition">
                                    <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-emerald-500 border-2 border-slate-900"></span>
                                </div>

                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h4 class="text-sm font-bold text-white group-hover:text-orange-400 transition truncate">
                                            {{ $other->name }}
                                        </h4>
                                        <span class="px-2 py-0.2 rounded text-[10px] font-bold capitalize
                                            {{ $other->isSenior() ? 'bg-amber-950 text-amber-300' : ($other->isAlumni() ? 'bg-purple-950 text-purple-300' : 'bg-sky-950 text-sky-300') }}">
                                            {{ $other->role }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-400 truncate mt-1">
                                        @if($latest)
                                            @if($latest->sender_id === $currentUser->id)
                                                <span class="text-orange-400 font-semibold">You: </span>
                                            @endif
                                            {{ $latest->message ?? ($latest->attachment_name ? 'Attachment sent' : 'Shared learning material') }}
                                        @else
                                            <span class="italic text-slate-500">Click to start conversation</span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-col items-end gap-2 shrink-0 ml-2">
                                <span class="text-[10px] font-medium text-slate-500">
                                    {{ $conv->last_message_at ? $conv->last_message_at->diffForHumans(null, true) : '' }}
                                </span>
                                @if($unread > 0)
                                    <span class="bg-gradient-to-r from-orange-500 to-amber-500 text-white text-[10px] font-black px-2.5 py-0.5 rounded-full shadow-sm animate-pulse">
                                        {{ $unread }} new
                                    </span>
                                @endif
                            </div>
                        </div>
                    </a>
                    @endif
                @empty
                    <div class="p-10 text-center bg-slate-900/40 rounded-3xl border border-slate-800/60 space-y-3">
                        <div class="w-14 h-14 rounded-2xl bg-slate-800/60 flex items-center justify-center text-slate-500 text-2xl mx-auto">
                            <i class="fa-solid fa-comments"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-white mb-1">No Active Chats</h4>
                            <p class="text-xs text-slate-400 max-w-xs mx-auto">
                                Search for any student, senior mentor, or alumni above to begin discussing coursework.
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
