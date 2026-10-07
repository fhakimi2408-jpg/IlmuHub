@extends('layouts.app')

@section('title', 'MyFiles')

@section('content')
<div class="max-w-xl mx-auto space-y-5 pb-8">

    <!-- Screen Title (SRS Diagram 3.1.4) -->
    <div class="flex items-center justify-between bg-slate-900/90 border border-slate-800 rounded-2xl px-4 py-3 shadow-md">
        <h2 class="text-base font-extrabold text-white flex items-center gap-2">
            <i class="fa-solid fa-folder-open text-orange-500"></i> MyFiles
        </h2>
        <span class="text-xs text-slate-400">
            {{ $user->name }}
        </span>
    </div>

    <!-- 1. Downloads Section (SRS Diagram 3.1.4: Downloads) -->
    <div class="bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800 rounded-3xl p-5 shadow-xl">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2">
                <div class="w-2.5 h-2.5 rounded-full bg-emerald-500"></div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-300">Downloads (Recent)</h3>
            </div>
            <span class="text-[11px] text-slate-400">{{ $downloadedMaterials->count() }} items</span>
        </div>

        <div class="space-y-2">
            @forelse($downloadedMaterials as $download)
                <div class="bg-slate-900/90 rounded-xl p-3 border border-slate-800 flex items-center justify-between hover:border-slate-700 transition">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-emerald-950/60 border border-emerald-800/50 flex items-center justify-center text-emerald-400 shrink-0 text-xs">
                            <i class="fa-solid fa-circle-down"></i>
                        </div>
                        <div class="min-w-0">
                            <a href="{{ route('materials.show', $download) }}" class="text-xs font-bold text-white hover:text-orange-400 truncate block">
                                ({{ $download->course_code }}) - {{ $download->title }}
                            </a>
                            <span class="text-[10px] text-slate-400">
                                Size: {{ $download->formatted_file_size }} • By {{ $download->user->name }}
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('materials.download', $download) }}" class="p-1.5 text-slate-400 hover:text-emerald-400" title="Re-download">
                            <i class="fa-solid fa-download text-xs"></i>
                        </a>
                        <a href="{{ route('materials.show', $download) }}" class="p-1.5 text-slate-400 hover:text-white" title="View">
                            <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center py-4 bg-slate-900/40 rounded-xl border border-slate-800/50">
                    <p class="text-xs text-slate-400 italic">No downloaded materials yet. Browse materials to download.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- 2. Upload Section (SRS Diagram 3.1.4 & 3.1.5 Upload Material) -->
    <div class="bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800 rounded-3xl p-5 shadow-xl">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2">
                <div class="w-2.5 h-2.5 rounded-full bg-orange-500"></div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-300">Upload Learning Content</h3>
            </div>
            <span class="text-[10px] text-orange-400 font-semibold">Max 50MB (PDF, PPT, DOC, Image)</span>
        </div>

        @if($user->canUpload())
            <form action="{{ route('materials.upload') }}" method="POST" enctype="multipart/form-data" id="upload-form" class="space-y-3">
                @csrf

                <!-- Title & Course Code -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div>
                        <label for="upload-title" class="block text-xs font-medium text-slate-300 mb-1">Material Title *</label>
                        <input type="text" id="upload-title" name="title" required placeholder="e.g. Computer System Summary"
                            class="w-full px-3 py-2 bg-slate-800/80 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-orange-500">
                    </div>
                    <div>
                        <label for="upload-course" class="block text-xs font-medium text-slate-300 mb-1">Course Code *</label>
                        <input type="text" id="upload-course" name="course_code" required placeholder="e.g. DTN3023, DTS3012"
                            class="w-full px-3 py-2 bg-slate-800/80 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 uppercase">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label for="upload-topic" class="block text-xs font-medium text-slate-300 mb-1">Topic / Category</label>
                        <input type="text" id="upload-topic" name="topic" placeholder="e.g. Operating Systems"
                            class="w-full px-3 py-2 bg-slate-800/80 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-orange-500">
                    </div>
                    <div>
                        <label for="upload-semester" class="block text-xs font-medium text-slate-300 mb-1">Semester</label>
                        <select id="upload-semester" name="semester"
                            class="w-full px-3 py-2 bg-slate-800/80 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-orange-500">
                            <option value="Semester 1">Semester 1</option>
                            <option value="Semester 2">Semester 2</option>
                            <option value="Semester 3">Semester 3</option>
                            <option value="Semester 4">Semester 4</option>
                            <option value="Semester 5" selected>Semester 5</option>
                            <option value="Semester 6">Semester 6</option>
                            <option value="Semester 7">Semester 7</option>
                            <option value="Semester 8">Semester 8</option>
                        </select>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="upload-desc" class="block text-xs font-medium text-slate-300 mb-1">Description / Notes</label>
                    <textarea id="upload-desc" name="description" rows="2" placeholder="Brief outline of contents, exam questions, etc."
                        class="w-full px-3 py-2 bg-slate-800/80 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-orange-500"></textarea>
                </div>

                <!-- Choose Files & Upload Status Percentage (SRS Diagram 3.1.4 & 3.1.5) -->
                <div class="p-3 bg-slate-800/40 border border-slate-700/80 rounded-2xl space-y-2">
                    <div class="flex items-center justify-between text-xs text-slate-300">
                        <span class="font-medium">Upload Status</span>
                        <span id="upload-percentage" class="text-orange-400 font-bold">0%</span>
                    </div>
                    <!-- Progress Bar -->
                    <div class="w-full h-2 rounded-full bg-slate-800 overflow-hidden">
                        <div id="progress-bar" class="h-full bg-gradient-to-r from-orange-500 to-amber-400 w-0 transition-all duration-300"></div>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <label for="file-upload-input"
                            class="px-3 py-2 bg-slate-800 hover:bg-slate-700 border border-slate-600 rounded-xl text-xs font-semibold text-slate-200 cursor-pointer transition whitespace-nowrap">
                            <i class="fa-solid fa-paperclip mr-1 text-orange-400"></i> Choose Files
                        </label>
                        <input type="file" id="file-upload-input" name="file" required accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png"
                            class="hidden" onchange="handleFileSelected(this)">
                        <span id="selected-file-label" class="text-xs text-slate-400 truncate flex-1 italic">
                            No files were uploaded yet
                        </span>
                    </div>
                </div>

                <!-- Upload Button (Diagram 3.1.4: FONT FREDOKA, BACKGROUND #ea5d06) -->
                <button type="submit" id="upload-submit-btn" class="w-full py-3 px-4 font-bold text-white rounded-xl gradient-orange-btn">
                    Upload
                </button>
            </form>
        @else
            <!-- Junior User Notice per Table 2.2 -->
            <div class="p-4 bg-sky-950/40 border border-sky-800/50 rounded-2xl text-center">
                <i class="fa-solid fa-circle-info text-2xl text-sky-400 mb-2"></i>
                <h4 class="text-xs font-bold text-sky-200">Junior User Role (Semester 1 - 4)</h4>
                <p class="text-[11px] text-slate-300 mt-1 leading-relaxed">
                    According to system role policies, junior students have full access to search, view, download, rate, and review materials. Uploading and managing contributions is reserved for Senior students (Semester 5+) and Alumni.
                </p>
            </div>
        @endif
    </div>

    <!-- 3. MyUpload Section (SRS Diagram 3.1.4 & Diagram 3.1.5 Delete & Select) -->
    <div class="bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800 rounded-3xl p-5 shadow-xl">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2">
                <div class="w-2.5 h-2.5 rounded-full bg-amber-500"></div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-300">MyUpload</h3>
            </div>

            @if($uploadedMaterials->count() > 0)
                <button type="button" onclick="toggleSelectMode()" id="edit-select-btn"
                    class="text-xs font-semibold text-orange-400 hover:text-orange-300 px-2 py-1 rounded bg-slate-800 border border-slate-700">
                    Edit / Select
                </button>
            @endif
        </div>

        @if($uploadedMaterials->count() > 0)
            <form action="{{ route('materials.bulk-action') }}" method="POST" id="bulk-action-form">
                @csrf
                <div class="space-y-2.5">
                    @foreach($uploadedMaterials as $upload)
                        <div class="bg-slate-900/90 rounded-2xl p-3 border border-slate-800 flex items-center justify-between hover:border-slate-700 transition">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <!-- Multi-select checkbox (hidden by default until Edit clicked) -->
                                <input type="checkbox" name="material_ids[]" value="{{ $upload->id }}"
                                    class="select-checkbox hidden rounded bg-slate-800 border-slate-700 text-orange-500 focus:ring-orange-500">

                                <div class="w-8 h-8 rounded-lg bg-orange-950/60 border border-orange-800/50 flex items-center justify-center text-orange-400 shrink-0 text-xs">
                                    <i class="fa-solid fa-file-arrow-up"></i>
                                </div>

                                <div class="min-w-0">
                                    <a href="{{ route('materials.show', $upload) }}" class="text-xs font-bold text-white hover:text-orange-400 truncate block">
                                        ({{ $upload->course_code }}) - {{ $upload->title }}
                                    </a>
                                    <div class="flex items-center gap-2 text-[10px] text-slate-400">
                                        <span>{{ $upload->formatted_file_size }}</span>
                                        <span>•</span>
                                        <span>{{ $upload->downloads_count }} downloads</span>
                                        <span>•</span>
                                        <span>★ {{ $upload->average_rating }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-1.5 shrink-0">
                                <!-- View -->
                                <a href="{{ route('materials.show', $upload) }}" class="p-1.5 text-slate-400 hover:text-white" title="View Material">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                </a>

                                <!-- Delete single (SRS Diagram 3.1.5 Delete Material & UC006) -->
                                <button type="button" onclick="confirmDeleteSingle({{ $upload->id }}, '{{ addslashes($upload->title) }}')"
                                    class="p-1.5 text-slate-400 hover:text-rose-400" title="Delete Material">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Select Action Toolbar (SRS Diagram 3.1.5: Share button, Copy button, Delete button) -->
                <div id="select-toolbar" class="hidden mt-4 pt-3 border-t border-slate-800 flex items-center justify-between">
                    <span class="text-xs text-slate-400">Batch selection</span>
                    <div class="flex items-center gap-2">
                        <button type="submit" name="action" value="delete" onclick="return confirm('Are you sure you want to delete selected materials?');"
                            class="px-3 py-1.5 rounded-xl text-xs font-bold text-rose-300 bg-rose-950 border border-rose-800 flex items-center gap-1.5">
                            <i class="fa-solid fa-trash"></i> Delete Selected
                        </button>
                    </div>
                </div>
            </form>

            <!-- Single Delete Hidden Form -->
            <form id="single-delete-form" action="" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @else
            <div class="text-center py-5 bg-slate-900/40 rounded-xl border border-slate-800/50">
                <p class="text-xs text-slate-400 italic">No materials uploaded by you yet.</p>
            </div>
        @endif
    </div>

</div>

<script>
    function handleFileSelected(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            document.getElementById('selected-file-label').textContent = file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
            document.getElementById('upload-percentage').textContent = '100%';
            document.getElementById('progress-bar').style.width = '100%';
            
            // Auto-fill title if empty
            const titleInput = document.getElementById('upload-title');
            if (!titleInput.value) {
                titleInput.value = file.name.replace(/\.[^/.]+$/, "");
            }
        }
    }

    function toggleSelectMode() {
        const checkboxes = document.querySelectorAll('.select-checkbox');
        const toolbar = document.getElementById('select-toolbar');
        const btn = document.getElementById('edit-select-btn');

        const isHidden = checkboxes[0]?.classList.contains('hidden');
        checkboxes.forEach(cb => cb.classList.toggle('hidden'));
        toolbar.classList.toggle('hidden');
        btn.textContent = isHidden ? 'Done' : 'Edit / Select';
    }

    function confirmDeleteSingle(id, title) {
        if (confirm("Are you sure you want to delete '" + title + "'?\n\n(Note: Downloaded copies on students' devices remain preserved per persistence rules)")) {
            const form = document.getElementById('single-delete-form');
            form.action = '/materials/' + id;
            form.submit();
        }
    }
</script>
@endsection
