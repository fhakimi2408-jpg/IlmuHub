@extends('layouts.app')

@section('title', 'Chat with ' . $otherUser->name)
@section('subtitle', 'Direct messaging with ' . $otherUser->name . ' (' . ucfirst($otherUser->role) . ')')

@section('content')
<div class="max-w-3xl mx-auto flex flex-col h-[78vh] sm:h-[82vh] glass-card border border-slate-800/80 rounded-3xl overflow-hidden shadow-2xl relative animate-fade-in">

    <!-- ═══ CHAT HEADER ═══ -->
    <div class="p-4 bg-slate-900/90 border-b border-slate-800/80 flex items-center justify-between shrink-0 backdrop-blur-md">
        <div class="flex items-center gap-3.5">
            <a href="{{ route('chat.index') }}" class="p-2 text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition">
                <i class="fa-solid fa-arrow-left text-sm"></i>
            </a>

            <div class="relative shrink-0">
                <img src="{{ $otherUser->avatar_url }}" alt="{{ $otherUser->name }}" class="w-10 h-10 rounded-2xl object-cover ring-2 ring-slate-700">
                <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full bg-emerald-500 border-2 border-slate-900"></span>
            </div>

            <div>
                <div class="flex items-center gap-2">
                    <h3 class="text-sm font-extrabold text-white leading-tight">{{ $otherUser->name }}</h3>
                    <span class="px-2 py-0.2 rounded text-[10px] font-bold capitalize
                        {{ $otherUser->isSenior() ? 'bg-amber-950 text-amber-300' : ($otherUser->isAlumni() ? 'bg-purple-950 text-purple-300' : 'bg-sky-950 text-sky-300') }}">
                        {{ $otherUser->role }}
                    </span>
                </div>
                <span class="text-[11px] text-emerald-400 font-semibold flex items-center gap-1 mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    {{ $otherUser->status_message ?? 'Online & Active' }}
                </span>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <!-- Clear History -->
            <form action="{{ route('chat.clear', $conversation) }}" method="POST" onsubmit="return confirm('Clear conversation history?');">
                @csrf
                <button type="submit" class="p-2 text-slate-400 hover:text-slate-200 hover:bg-slate-800 rounded-xl text-xs transition" title="Clear Chat History">
                    <i class="fa-solid fa-eraser"></i>
                </button>
            </form>

            <!-- Report Button -->
            <button type="button" onclick="alert('User reported to MetaHub administration for moderation.')"
                class="px-3 py-1.5 text-xs font-bold text-rose-400 bg-rose-950/40 hover:bg-rose-900/60 border border-rose-800/50 rounded-xl transition" title="Report User">
                <i class="fa-solid fa-flag text-[10px] mr-1"></i> Report
            </button>
        </div>
    </div>

    <!-- ═══ MESSAGES STREAM ═══ -->
    <div id="messages-container" class="flex-1 p-4 sm:p-6 overflow-y-auto space-y-4 dot-bg">
        @forelse($messages as $msg)
            @php $isMe = ($msg->sender_id === $currentUser->id); @endphp
            <div class="flex flex-col {{ $isMe ? 'items-end' : 'items-start' }}" data-message-id="{{ $msg->id }}">
                <div class="max-w-[85%] sm:max-w-[70%] rounded-2xl p-3.5 shadow-md text-xs sm:text-sm leading-relaxed
                    {{ $isMe ? 'bg-gradient-to-r from-orange-600 to-amber-600 text-white rounded-br-xs shadow-orange-500/10' : 'bg-slate-900/90 text-slate-100 rounded-bl-xs border border-slate-800/90 shadow-slate-950/50' }}">

                    <!-- Shared Material Card if attached -->
                    @if($msg->sharedMaterial)
                        <div class="mb-2.5 p-3 bg-black/40 rounded-xl border border-white/15 text-xs space-y-2">
                            <span class="text-[10px] font-black uppercase tracking-wider text-amber-300 flex items-center gap-1.5">
                                <i class="fa-solid fa-book-bookmark"></i> Shared Learning Material
                            </span>
                            <div>
                                <h4 class="font-bold text-white text-xs leading-snug">{{ $msg->sharedMaterial->title }}</h4>
                                <span class="text-[10px] text-slate-300 block mt-0.5">{{ $msg->sharedMaterial->course_code }} • {{ $msg->sharedMaterial->formatted_file_size }}</span>
                            </div>
                            <div class="flex gap-2 pt-1">
                                <a href="{{ route('materials.show', $msg->sharedMaterial) }}" class="px-3 py-1 bg-white/20 hover:bg-white/30 text-white rounded-lg text-[10px] font-bold transition">
                                    Preview Notes
                                </a>
                                <a href="{{ route('materials.download', $msg->sharedMaterial) }}" class="px-3 py-1 bg-white/10 hover:bg-white/20 text-white rounded-lg text-[10px] font-bold transition">
                                    Download
                                </a>
                            </div>
                        </div>
                    @endif

                    <!-- Attachment if uploaded -->
                    @if($msg->attachment_path)
                        @if(in_array($msg->attachment_type, ['jpg', 'jpeg', 'png']))
                            <div class="mb-2.5 rounded-xl overflow-hidden border border-white/15 shadow-sm">
                                <img src="{{ asset('storage/' . $msg->attachment_path) }}" alt="Attachment" class="max-h-60 w-auto rounded-xl object-contain">
                            </div>
                        @else
                            <div class="mb-2.5 p-2.5 bg-black/30 rounded-xl flex items-center justify-between gap-3 border border-white/10">
                                <div class="flex items-center gap-2 truncate">
                                    <i class="fa-solid fa-file-lines text-amber-300 text-sm"></i>
                                    <span class="truncate text-xs font-semibold">{{ $msg->attachment_name }}</span>
                                </div>
                                <a href="{{ asset('storage/' . $msg->attachment_path) }}" target="_blank" download class="p-1 hover:text-white shrink-0">
                                    <i class="fa-solid fa-download text-xs"></i>
                                </a>
                            </div>
                        @endif
                    @endif

                    <!-- Message Body -->
                    @if($msg->message)
                        <p class="whitespace-pre-wrap">{{ $msg->message }}</p>
                    @endif
                </div>

                <div class="flex items-center gap-1.5 text-[10px] text-slate-500 mt-1 px-1">
                    <span>{{ $msg->created_at->format('g:i A') }}</span>
                    @if($isMe)
                        <i class="fa-solid fa-check-double text-[9px] {{ $msg->is_read ? 'text-sky-400' : 'text-slate-500' }}"></i>
                    @endif
                </div>
            </div>
        @empty
            <div class="h-full flex flex-col items-center justify-center text-center p-8 text-slate-500 space-y-2">
                <div class="w-14 h-14 rounded-2xl bg-slate-800/60 flex items-center justify-center text-slate-500 text-2xl mx-auto">
                    <i class="fa-regular fa-comments"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-300">Start of your conversation</h4>
                <p class="text-xs text-slate-500 max-w-xs">Send a message or share past year papers directly to {{ $otherUser->name }}.</p>
            </div>
        @endforelse
    </div>

    <!-- ═══ ATTACHMENT PREVIEW CHIP ═══ -->
    <div id="attachment-preview-bar" class="hidden px-5 py-2.5 bg-slate-900 border-t border-slate-800 flex items-center justify-between text-xs text-orange-400">
        <div class="flex items-center gap-2 truncate">
            <i class="fa-solid fa-paperclip"></i>
            <span id="attachment-preview-name" class="truncate text-slate-200 font-semibold"></span>
        </div>
        <button type="button" onclick="clearAttachment()" class="text-slate-400 hover:text-white p-1">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <!-- ═══ CHAT INPUT FORM ═══ -->
    <form action="{{ route('chat.send', $conversation) }}" method="POST" enctype="multipart/form-data" id="chat-form"
        class="p-3 sm:p-4 bg-slate-900/95 border-t border-slate-800/80 flex items-center gap-2 shrink-0 backdrop-blur-md">
        @csrf

        <!-- Camera Attachment -->
        <button type="button" onclick="document.getElementById('camera-input').click()"
            class="p-2.5 text-slate-400 hover:text-orange-400 hover:bg-slate-800 rounded-xl transition" title="Take photo / Camera">
            <i class="fa-solid fa-camera text-base"></i>
        </button>
        <input type="file" id="camera-input" name="camera_photo" accept="image/*" capture="environment" class="hidden" onchange="attachFile(this)">

        <!-- File / Document Attachment -->
        <button type="button" onclick="document.getElementById('file-attachment-input').click()"
            class="p-2.5 text-slate-400 hover:text-orange-400 hover:bg-slate-800 rounded-xl transition" title="Attach Document or Image">
            <i class="fa-solid fa-paperclip text-base"></i>
        </button>
        <input type="file" id="file-attachment-input" name="attachment" accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png" class="hidden" onchange="attachFile(this)">

        <!-- Input Box -->
        <div class="flex-1 relative">
            <input type="text" name="message" id="message-input" autocomplete="off" placeholder="Write a message to {{ $otherUser->name }}..."
                class="w-full px-4 py-2.5 bg-slate-950 border border-slate-700/80 rounded-2xl text-xs sm:text-sm text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition">
        </div>

        <!-- Send Button -->
        <button type="submit" class="px-5 py-2.5 rounded-2xl text-white font-bold text-xs sm:text-sm gradient-orange-btn flex items-center justify-center gap-1.5 shrink-0 shadow-md">
            <i class="fa-solid fa-paper-plane text-xs"></i>
            <span class="hidden sm:inline">Send</span>
        </button>
    </form>

</div>

<script>
    const msgContainer = document.getElementById('messages-container');
    function scrollToBottom() {
        if (msgContainer) {
            msgContainer.scrollTop = msgContainer.scrollHeight;
        }
    }
    scrollToBottom();

    function attachFile(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            document.getElementById('attachment-preview-name').textContent = file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
            document.getElementById('attachment-preview-bar').classList.remove('hidden');
        }
    }

    function clearAttachment() {
        document.getElementById('camera-input').value = '';
        document.getElementById('file-attachment-input').value = '';
        document.getElementById('attachment-preview-bar').classList.add('hidden');
    }

    // Live Message Polling
    let lastMessageId = 0;
    const existingMsgEls = document.querySelectorAll('[data-message-id]');
    if (existingMsgEls.length > 0) {
        lastMessageId = parseInt(existingMsgEls[existingMsgEls.length - 1].getAttribute('data-message-id')) || 0;
    }

    setInterval(function() {
        fetch("{{ route('chat.poll', $conversation) }}?last_id=" + lastMessageId, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.messages && data.messages.length > 0) {
                data.messages.forEach(msg => {
                    if (msg.id > lastMessageId) {
                        lastMessageId = msg.id;
                        const isMe = (msg.sender_id === {{ $currentUser->id }});
                        const bubble = document.createElement('div');
                        bubble.className = 'flex flex-col ' + (isMe ? 'items-end' : 'items-start');
                        bubble.setAttribute('data-message-id', msg.id);

                        let cardHtml = '';
                        if (msg.shared_material) {
                            cardHtml = `<div class="mb-2 p-2 bg-black/30 rounded-xl text-xs font-bold text-amber-300">Shared: ${msg.shared_material.title}</div>`;
                        }

                        bubble.innerHTML = `
                            <div class="max-w-[85%] sm:max-w-[70%] rounded-2xl p-3.5 shadow-md text-xs sm:text-sm leading-relaxed ${isMe ? 'bg-gradient-to-r from-orange-600 to-amber-600 text-white rounded-br-xs' : 'bg-slate-900 text-slate-100 rounded-bl-xs border border-slate-800'}">
                                ${cardHtml}
                                <p class="whitespace-pre-wrap">${msg.message || ''}</p>
                            </div>
                            <div class="text-[10px] text-slate-500 mt-1 px-1">Just now</div>
                        `;
                        msgContainer.appendChild(bubble);
                    }
                });
                scrollToBottom();
            }
        })
        .catch(err => console.error("Poll error:", err));
    }, 3000);
</script>
@endsection
