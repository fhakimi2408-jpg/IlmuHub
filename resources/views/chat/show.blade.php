@extends('layouts.app')

@section('title', 'Chat with ' . $otherUser->name)

@section('content')
<div class="max-w-xl mx-auto flex flex-col h-[78vh] bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800 rounded-3xl overflow-hidden shadow-2xl relative">

    <!-- Header (SRS Diagram 3.4.3: Back button, Recipient info, Report button) -->
    <div class="p-3.5 bg-slate-900 border-b border-slate-800 flex items-center justify-between shrink-0">
        <div class="flex items-center gap-3">
            <a href="{{ route('chat.index') }}" class="text-slate-400 hover:text-white p-1">
                <i class="fa-solid fa-arrow-left text-sm"></i>
            </a>

            <div class="relative">
                <img src="{{ $otherUser->avatar_url }}" alt="{{ $otherUser->name }}" class="w-9 h-9 rounded-full object-cover">
                <span class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full bg-emerald-500 border border-slate-900"></span>
            </div>

            <div>
                <h3 class="text-xs sm:text-sm font-bold text-white leading-tight">{{ $otherUser->name }}</h3>
                <span class="text-[11px] text-emerald-400 font-medium">
                    {{ $otherUser->status_message ?? 'Active now' }}
                </span>
            </div>
        </div>

        <div class="flex items-center gap-1">
            <!-- Clear History (SRS Activity Diagram 3.6.1.15) -->
            <form action="{{ route('chat.clear', $conversation) }}" method="POST" onsubmit="return confirm('Clear conversation history?');">
                @csrf
                <button type="submit" class="p-2 text-slate-400 hover:text-slate-200 text-xs" title="Clear History">
                    <i class="fa-solid fa-eraser"></i>
                </button>
            </form>

            <!-- Report Button (Diagram 3.4.3) -->
            <button type="button" onclick="alert('User reported to IlmuHub administration for review.')"
                class="px-2.5 py-1 text-[11px] font-semibold text-rose-400 bg-rose-950/40 hover:bg-rose-900/60 border border-rose-800/50 rounded-lg transition" title="Report Button">
                Report
            </button>
        </div>
    </div>

    <!-- Messages Container (SRS Diagram 3.4.3: Chat Bubbles) -->
    <div id="messages-container" class="flex-1 p-4 overflow-y-auto space-y-3.5">
        @forelse($messages as $msg)
            @php $isMe = ($msg->sender_id === $currentUser->id); @endphp
            <div class="flex flex-col {{ $isMe ? 'items-end' : 'items-start' }}" data-message-id="{{ $msg->id }}">
                <div class="max-w-[82%] sm:max-w-[75%] rounded-2xl p-3 shadow-md text-xs leading-relaxed
                    {{ $isMe ? 'bg-gradient-to-r from-orange-600 to-amber-600 text-white rounded-br-xs' : 'bg-slate-800/90 text-slate-100 rounded-bl-xs border border-slate-700/80' }}">

                    <!-- Shared Material Card if attached -->
                    @if($msg->sharedMaterial)
                        <div class="mb-2 p-2.5 bg-black/30 rounded-xl border border-white/10 text-xs">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-amber-300 block mb-1">
                                <i class="fa-solid fa-book-bookmark mr-1"></i> Shared Learning Material
                            </span>
                            <h4 class="font-bold text-white text-xs">{{ $msg->sharedMaterial->title }}</h4>
                            <span class="text-[10px] opacity-80 block">{{ $msg->sharedMaterial->course_code }} • {{ $msg->sharedMaterial->formatted_file_size }}</span>
                            <div class="mt-2 flex gap-1.5">
                                <a href="{{ route('materials.show', $msg->sharedMaterial) }}" class="px-2.5 py-1 bg-white/20 hover:bg-white/30 text-white rounded-lg text-[10px] font-bold transition">
                                    Open Material
                                </a>
                                <a href="{{ route('materials.download', $msg->sharedMaterial) }}" class="px-2.5 py-1 bg-white/10 hover:bg-white/20 text-white rounded-lg text-[10px] font-bold transition">
                                    Download
                                </a>
                            </div>
                        </div>
                    @endif

                    <!-- Attachment -->
                    @if($msg->attachment_path)
                        @if(in_array($msg->attachment_type, ['jpg', 'jpeg', 'png']))
                            <div class="mb-2 rounded-lg overflow-hidden border border-white/10">
                                <img src="{{ asset('storage/' . $msg->attachment_path) }}" alt="Attachment" class="max-h-48 w-auto rounded-lg object-contain">
                            </div>
                        @else
                            <div class="mb-2 p-2 bg-black/20 rounded-lg flex items-center justify-between gap-2">
                                <div class="flex items-center gap-1.5 truncate">
                                    <i class="fa-solid fa-file-lines text-xs text-amber-300"></i>
                                    <span class="truncate text-[11px]">{{ $msg->attachment_name }}</span>
                                </div>
                                <a href="{{ asset('storage/' . $msg->attachment_path) }}" target="_blank" download class="p-1 hover:text-white">
                                    <i class="fa-solid fa-download text-xs"></i>
                                </a>
                            </div>
                        @endif
                    @endif

                    <!-- Text Message -->
                    @if($msg->message)
                        <p class="whitespace-pre-wrap">{{ $msg->message }}</p>
                    @endif
                </div>

                <div class="flex items-center gap-1 text-[10px] text-slate-500 mt-1 px-1">
                    <span>{{ $msg->created_at->format('g:i A') }}</span>
                    @if($isMe)
                        <i class="fa-solid fa-check-double text-[9px] {{ $msg->is_read ? 'text-sky-400' : 'text-slate-500' }}"></i>
                    @endif
                </div>
            </div>
        @empty
            <div class="h-full flex flex-col items-center justify-center text-center p-6 text-slate-500">
                <i class="fa-regular fa-comment-dots text-4xl mb-2 text-slate-600"></i>
                <p class="text-xs">No messages yet. Say hello to {{ $otherUser->name }}!</p>
            </div>
        @endforelse
    </div>

    <!-- Selected Attachment Preview Indicator -->
    <div id="attachment-preview-bar" class="hidden px-4 py-2 bg-slate-900 border-t border-slate-800 flex items-center justify-between text-xs text-orange-400">
        <div class="flex items-center gap-2 truncate">
            <i class="fa-solid fa-paperclip"></i>
            <span id="attachment-preview-name" class="truncate text-slate-200"></span>
        </div>
        <button type="button" onclick="clearAttachment()" class="text-slate-400 hover:text-white">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <!-- Typing Box & Actions (SRS Diagram 3.4.3: Camera, Gallery, Typing Box, Send Button) -->
    <form action="{{ route('chat.send', $conversation) }}" method="POST" enctype="multipart/form-data" id="chat-form"
        class="p-3 bg-slate-900 border-t border-slate-800 flex items-center gap-2 shrink-0">
        @csrf

        <!-- Camera Button (Diagram 3.4.3) -->
        <button type="button" onclick="document.getElementById('camera-input').click()"
            class="p-2 text-slate-400 hover:text-orange-400 hover:bg-slate-800 rounded-xl transition" title="Take photo / Camera">
            <i class="fa-solid fa-camera text-sm"></i>
        </button>
        <input type="file" id="camera-input" name="camera_photo" accept="image/*" capture="environment" class="hidden" onchange="attachFile(this)">

        <!-- Gallery / File Button (Diagram 3.4.3) -->
        <button type="button" onclick="document.getElementById('file-attachment-input').click()"
            class="p-2 text-slate-400 hover:text-orange-400 hover:bg-slate-800 rounded-xl transition" title="Gallery / Files">
            <i class="fa-solid fa-image text-sm"></i>
        </button>
        <input type="file" id="file-attachment-input" name="attachment" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="hidden" onchange="attachFile(this)">

        <!-- Typing Box (Diagram 3.4.3) -->
        <div class="flex-1 relative">
            <input type="text" name="message" id="message-input" autocomplete="off" placeholder="Write a message..."
                class="w-full px-3.5 py-2 bg-slate-950 border border-slate-700 rounded-xl text-xs sm:text-sm text-white placeholder-slate-500 focus:outline-none focus:border-orange-500">
        </div>

        <!-- Send Button (SRS Diagram 3.4.3: Font Fredoka, Background #ea5d06) -->
        <button type="submit" class="px-3.5 py-2 rounded-xl text-white font-bold text-xs gradient-orange-btn flex items-center justify-center shrink-0">
            <i class="fa-solid fa-paper-plane text-xs sm:mr-1"></i>
            <span class="hidden sm:inline">Send</span>
        </button>
    </form>

</div>

<script>
    // Scroll chat to bottom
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
            document.getElementById('attachment-preview-name').textContent = file.name;
            document.getElementById('attachment-preview-bar').classList.remove('hidden');
        }
    }

    function clearAttachment() {
        document.getElementById('camera-input').value = '';
        document.getElementById('file-attachment-input').value = '';
        document.getElementById('attachment-preview-bar').classList.add('hidden');
    }

    // Live Message Polling (SRS Table 3.15 & UC014)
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
                        // Append message element
                        const isMe = (msg.sender_id === {{ $currentUser->id }});
                        const bubble = document.createElement('div');
                        bubble.className = 'flex flex-col ' + (isMe ? 'items-end' : 'items-start');
                        bubble.setAttribute('data-message-id', msg.id);

                        let cardHtml = '';
                        if (msg.shared_material) {
                            cardHtml = `<div class="mb-2 p-2 bg-black/30 rounded-lg text-xs font-bold text-amber-300">Shared: ${msg.shared_material.title}</div>`;
                        }

                        bubble.innerHTML = `
                            <div class="max-w-[82%] sm:max-w-[75%] rounded-2xl p-3 shadow-md text-xs leading-relaxed ${isMe ? 'bg-gradient-to-r from-orange-600 to-amber-600 text-white rounded-br-xs' : 'bg-slate-800/90 text-slate-100 rounded-bl-xs border border-slate-700/80'}">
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
