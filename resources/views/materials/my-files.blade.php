@extends('layouts.app')

@section('title', 'My Files')
@section('subtitle', 'Manage your downloaded notes, upload new resources, and organize your files')

@section('content')
<div class="space-y-6 animate-fade-in max-w-5xl">

    <!-- ═══ TOP SUMMARY CARDS ═══ -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Downloads Stat -->
        <div class="glass-card rounded-2xl p-5 relative overflow-hidden border border-slate-800/80">
            <div class="absolute -top-6 -right-6 w-20 h-20 bg-emerald-600/15 rounded-full blur-2xl pointer-events-none"></div>
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-500/15 border border-emerald-500/25 flex items-center justify-center text-emerald-400 text-xl shrink-0">
                    <i class="fa-solid fa-cloud-arrow-down"></i>
                </div>
                <div>
                    <span class="text-2xl font-black text-white block">{{ $downloadedMaterials->count() }}</span>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Downloaded Files</span>
                </div>
            </div>
        </div>

        <!-- Uploads Stat -->
        <div class="glass-card rounded-2xl p-5 relative overflow-hidden border border-slate-800/80">
            <div class="absolute -top-6 -right-6 w-20 h-20 bg-orange-600/15 rounded-full blur-2xl pointer-events-none"></div>
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-orange-500/15 border border-orange-500/25 flex items-center justify-center text-orange-400 text-xl shrink-0">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                </div>
                <div>
                    <span class="text-2xl font-black text-white block">{{ $uploadedMaterials->count() }}</span>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Uploaded Notes</span>
                </div>
            </div>
        </div>

        <!-- Role Permissions Card -->
        <div class="glass-card rounded-2xl p-5 relative overflow-hidden border border-slate-800/80 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Your Role Status</span>
                <div class="flex items-center gap-2 mt-1">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold
                        {{ $user->isSenior() ? 'bg-amber-950 text-amber-300 border border-amber-700/60' : 
                          ($user->isAlumni() ? 'bg-purple-950 text-purple-300 border border-purple-700/60' : 
                          'bg-sky-950 text-sky-300 border border-sky-700/60') }}">
                        <i class="fa-solid fa-id-badge mr-1"></i>{{ ucfirst($user->role) }}
                    </span>
                    @if($user->canUpload())
                        <span class="text-[11px] text-emerald-400 font-semibold flex items-center gap-1">
                            <i class="fa-solid fa-circle-check text-[10px]"></i> Upload enabled
                        </span>
                    @else
                        <span class="text-[11px] text-slate-400">Download only</span>
                    @endif
                </div>
            </div>
            <div class="text-right">
                <button type="button" onclick="switchTab('new-upload')"
                    class="px-3.5 py-2 text-xs font-bold text-white rounded-xl gradient-orange-btn inline-flex items-center gap-1.5 shadow-sm cursor-pointer">
                    <i class="fa-solid fa-plus text-[10px]"></i> Upload
                </button>
            </div>
        </div>
    </div>

    <!-- ═══ NAVIGATION TABS ═══ -->
    <div class="flex items-center gap-2 border-b border-slate-800 pb-3">
        <button type="button" onclick="switchTab('downloads')" id="tab-btn-downloads"
            class="myfiles-tab myfiles-tab-active px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition flex items-center gap-2 bg-slate-800 text-white border border-slate-700 cursor-pointer">
            <i class="fa-solid fa-arrow-down text-emerald-400"></i>
            <span>Downloaded Files</span>
            <span class="myfiles-tab-count px-2 py-0.2 text-[10px] rounded-full bg-slate-900 text-slate-300">{{ $downloadedMaterials->count() }}</span>
        </button>

        <button type="button" onclick="switchTab('uploads')" id="tab-btn-uploads"
            class="myfiles-tab px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition flex items-center gap-2 text-slate-400 hover:text-white hover:bg-slate-800/60 border border-transparent cursor-pointer">
            <i class="fa-solid fa-arrow-up text-orange-400"></i>
            <span>My Uploads</span>
            <span class="myfiles-tab-count px-2 py-0.2 text-[10px] rounded-full bg-slate-900 text-slate-400">{{ $uploadedMaterials->count() }}</span>
        </button>

        <button type="button" onclick="switchTab('new-upload')" id="tab-btn-new-upload"
            class="myfiles-tab px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition flex items-center gap-2 text-slate-400 hover:text-white hover:bg-slate-800/60 border border-transparent ml-auto sm:ml-0 cursor-pointer">
            <i class="fa-solid fa-plus text-amber-400"></i>
            <span>Upload New</span>
        </button>
    </div>

    <!-- ═══ TAB 1: DOWNLOADED MATERIALS ═══ -->
    <div id="tab-content-downloads" class="space-y-3">
        <div class="flex items-center justify-between px-1">
            <h3 class="text-sm font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-emerald-400"></i>
                <span>Recent Downloads on this Device</span>
            </h3>
            <span class="text-xs text-slate-400">{{ $downloadedMaterials->count() }} total files</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
            @forelse($downloadedMaterials as $download)
                <div class="bg-gradient-to-br from-slate-900/95 to-slate-950/95 border border-slate-800/80 hover:border-slate-700/80 rounded-2xl p-4 flex flex-col justify-between shadow-lg transition-all duration-200 group">
                    <div>
                        <div class="flex items-start justify-between gap-3 mb-2.5">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-10 h-10 rounded-xl bg-emerald-950/60 border border-emerald-800/40 flex items-center justify-center text-emerald-400 text-base shrink-0 shadow-sm group-hover:scale-105 transition">
                                    <i class="fa-solid fa-file-pdf"></i>
                                </div>
                                <div class="min-w-0">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-black bg-sky-950/80 border border-sky-800/60 text-sky-300 inline-block mb-1">
                                        {{ $download->course_code }}
                                    </span>
                                    <a href="{{ route('materials.show', $download) }}" class="text-sm font-bold text-white hover:text-orange-400 transition truncate block leading-snug">
                                        {{ $download->title }}
                                    </a>
                                </div>
                            </div>
                        </div>

                        <p class="text-xs text-slate-400 line-clamp-1 mb-3">
                            {{ $download->description ?? 'Notes and reference materials' }}
                        </p>
                    </div>

                    <div class="pt-3 border-t border-slate-800/80 flex items-center justify-between text-xs text-slate-400">
                        <div class="flex items-center gap-2 text-[11px] truncate">
                            <img src="{{ $download->user?->avatar_url ?? 'https://ui-avatars.com/api/?name=User' }}" alt="{{ $download->user?->name ?? 'User' }}" class="w-4 h-4 rounded-full">
                            <span class="truncate">{{ $download->user?->name ?? 'UPSI Student' }}</span>
                            <span>•</span>
                            <span>{{ $download->formatted_file_size }}</span>
                        </div>

                        <div class="flex items-center gap-1.5 shrink-0">
                            <a href="{{ route('materials.download', $download) }}"
                                class="myfiles-dl-btn p-2 text-slate-400 hover:text-emerald-400 hover:bg-slate-800/80 rounded-xl transition" title="Download Again">
                                <i class="fa-solid fa-download text-xs"></i>
                            </a>
                            <a href="{{ route('materials.show', $download) }}"
                                class="myfiles-view-btn px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold rounded-xl transition">
                                View
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center bg-slate-900/40 rounded-3xl border border-slate-800/60">
                    <div class="w-14 h-14 rounded-2xl bg-slate-800/60 flex items-center justify-center text-slate-500 text-2xl mx-auto mb-3">
                        <i class="fa-solid fa-folder-open"></i>
                    </div>
                    <h4 class="text-sm font-bold text-white mb-1">No Downloads Yet</h4>
                    <p class="text-xs text-slate-400 max-w-sm mx-auto mb-4">
                        Search and download notes, slides, or past year papers to access them quickly here.
                    </p>
                    <a href="{{ route('materials.search') }}" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-bold text-white rounded-xl gradient-orange-btn">
                        <i class="fa-solid fa-magnifying-glass"></i> Explore Notes
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- ═══ TAB 2: MY UPLOADED MATERIALS ═══ -->
    <div id="tab-content-uploads" class="hidden space-y-3">
        <div class="flex items-center justify-between px-1">
            <h3 class="text-sm font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-cloud-arrow-up text-orange-400"></i>
                <span>Materials Shared by You</span>
            </h3>

            @if($uploadedMaterials->count() > 0)
                <button type="button" onclick="toggleSelectMode()" id="edit-select-btn"
                    class="myfiles-select-btn text-xs font-bold text-orange-400 hover:text-orange-300 px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-750 border border-slate-700 transition flex items-center gap-1.5 cursor-pointer">
                    <i class="fa-solid fa-list-check"></i>
                    <span>Select Multiple</span>
                </button>
            @endif
        </div>

        @if($uploadedMaterials->count() > 0)
            <form action="{{ route('materials.bulk-action') }}" method="POST" id="bulk-action-form">
                @csrf
                <div class="space-y-2.5">
                    @foreach($uploadedMaterials as $upload)
                        <div class="bg-gradient-to-r from-slate-900/95 to-slate-950/95 border border-slate-800/80 hover:border-slate-700/80 rounded-2xl p-4 flex items-center justify-between shadow-lg transition-all duration-200">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <!-- Multi-select checkbox -->
                                <input type="checkbox" name="material_ids[]" value="{{ $upload->id }}"
                                    class="select-checkbox hidden rounded-lg bg-slate-800 border-slate-600 text-orange-500 focus:ring-orange-500 w-4 h-4 cursor-pointer">

                                <div class="w-10 h-10 rounded-xl bg-orange-950/60 border border-orange-800/50 flex items-center justify-center text-orange-400 text-base shrink-0 shadow-sm">
                                    <i class="fa-solid fa-file-arrow-up"></i>
                                </div>

                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-black bg-sky-950 text-sky-300 border border-sky-800/50">
                                            {{ $upload->course_code }}
                                        </span>
                                        <a href="{{ route('materials.show', $upload) }}" class="text-xs sm:text-sm font-bold text-white hover:text-orange-400 truncate block">
                                            {{ $upload->title }}
                                        </a>
                                    </div>
                                    <div class="flex items-center gap-3 text-[11px] text-slate-400 mt-1">
                                        <span><i class="fa-solid fa-download text-[10px] text-slate-500 mr-1"></i>{{ $upload->downloads_count }} downloads</span>
                                        <span>•</span>
                                        <span><i class="fa-solid fa-star text-[10px] text-amber-400 mr-1"></i>{{ $upload->average_rating }}</span>
                                        <span>•</span>
                                        <span>{{ $upload->formatted_file_size }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0 ml-3">
                                <a href="{{ route('materials.show', $upload) }}"
                                    class="p-2 text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition" title="Preview">
                                    <i class="fa-solid fa-eye text-sm"></i>
                                </a>

                                <button type="button" onclick="confirmDeleteSingle({{ $upload->id }}, '{{ addslashes($upload->title) }}')"
                                    class="p-2 text-slate-400 hover:text-rose-400 hover:bg-rose-950/40 rounded-xl transition cursor-pointer" title="Delete Upload">
                                    <i class="fa-solid fa-trash-can text-sm"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Batch Action Toolbar -->
                <div id="select-toolbar" class="hidden mt-4 p-3.5 bg-slate-900/90 rounded-2xl border border-slate-800 flex items-center justify-between shadow-xl">
                    <span class="text-xs font-semibold text-slate-300 flex items-center gap-2">
                        <i class="fa-solid fa-check-double text-orange-400"></i>
                        <span>Select materials to manage in batch</span>
                    </span>
                    <button type="submit" name="action" value="delete" onclick="return confirm('Are you sure you want to delete selected materials?');"
                        class="px-4 py-2 rounded-xl text-xs font-bold text-rose-300 bg-rose-950/80 hover:bg-rose-900 border border-rose-800 flex items-center gap-2 transition shadow-sm cursor-pointer">
                        <i class="fa-solid fa-trash"></i> Delete Selected
                    </button>
                </div>
            </form>

            <form id="single-delete-form" action="" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @else
            <div class="py-12 text-center bg-slate-900/40 rounded-3xl border border-slate-800/60">
                <div class="w-14 h-14 rounded-2xl bg-slate-800/60 flex items-center justify-center text-slate-500 text-2xl mx-auto mb-3">
                    <i class="fa-solid fa-upload"></i>
                </div>
                <h4 class="text-sm font-bold text-white mb-1">No Uploads Yet</h4>
                <p class="text-xs text-slate-400 max-w-sm mx-auto mb-4">
                    Share your revision summaries or past papers with your junior course mates.
                </p>
                @if($user->canUpload())
                    <button type="button" onclick="switchTab('new-upload')" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-bold text-white rounded-xl gradient-orange-btn cursor-pointer">
                        <i class="fa-solid fa-plus"></i> Upload First Note
                    </button>
                @endif
            </div>
        @endif
    </div>

    <!-- ═══ TAB 3: UPLOAD FORM SECTION ═══ -->
    <div id="tab-content-new-upload" class="hidden">
        <div class="myfiles-upload-card glass-card rounded-3xl p-6 sm:p-8 border border-slate-800/80 shadow-2xl relative overflow-hidden">
            <div class="absolute -top-12 -right-12 w-48 h-48 bg-orange-600/15 rounded-full blur-3xl pointer-events-none"></div>

            <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-800/80">
                <div>
                    <h3 class="text-lg font-extrabold text-white flex items-center gap-2.5">
                        <i class="fa-solid fa-cloud-arrow-up text-orange-500"></i>
                        <span>Upload Learning Content</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Share notes, revision guides, slides, or past year exam papers</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-orange-500/15 text-orange-400 border border-orange-500/30">
                    Max 50MB
                </span>
            </div>

            @if($user->canUpload())
                <form action="{{ route('materials.upload') }}" method="POST" enctype="multipart/form-data" id="upload-form" class="space-y-4">
                    @csrf

                    <!-- Title & Course Code -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="upload-title" class="block text-xs font-bold text-slate-300 mb-1.5">Material Title *</label>
                            <input type="text" id="upload-title" name="title" required placeholder="e.g. DTN3023 Complete Final Revision Notes"
                                class="w-full px-4 py-2.5 bg-slate-950/80 border border-slate-700/80 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition">
                        </div>
                        <div>
                            <label for="upload-course" class="block text-xs font-bold text-slate-300 mb-1.5">Course Code *</label>
                            <input type="text" id="upload-course" name="course_code" required placeholder="e.g. DTN3023, DTS3012, UPU3112"
                                class="w-full px-4 py-2.5 bg-slate-950/80 border border-slate-700/80 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 uppercase transition">
                        </div>
                    </div>

                    <!-- Topic & Semester -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="upload-topic" class="block text-xs font-bold text-slate-300 mb-1.5">Topic / Category</label>
                            <input type="text" id="upload-topic" name="topic" placeholder="e.g. Network Layer & Subnetting"
                                class="w-full px-4 py-2.5 bg-slate-950/80 border border-slate-700/80 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition">
                        </div>
                        <div>
                            <label for="upload-semester" class="block text-xs font-bold text-slate-300 mb-1.5">Target Semester</label>
                            <select id="upload-semester" name="semester"
                                class="w-full px-4 py-2.5 bg-slate-950/80 border border-slate-700/80 rounded-xl text-sm text-white focus:outline-none focus:border-orange-500">
                                @for($i = 1; $i <= 8; $i++)
                                    <option value="Semester {{ $i }}" {{ $i == 5 ? 'selected' : '' }}>Semester {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="upload-desc" class="block text-xs font-bold text-slate-300 mb-1.5">Description / Key Highlights</label>
                        <textarea id="upload-desc" name="description" rows="2" placeholder="Describe what's included: lecture slides summary, past year worked solutions, cheat sheet..."
                            class="w-full px-4 py-2.5 bg-slate-950/80 border border-slate-700/80 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition"></textarea>
                    </div>

                    <!-- File Dropzone & Status -->
                    <div class="myfiles-dropzone p-5 bg-slate-950/60 border-2 border-dashed border-slate-700/80 hover:border-orange-500/60 rounded-2xl transition space-y-3 text-center">
                        <div class="w-12 h-12 rounded-2xl bg-orange-500/15 text-orange-400 flex items-center justify-center mx-auto text-xl">
                            <i class="fa-solid fa-file-arrow-up"></i>
                        </div>
                        <div>
                            <label for="file-upload-input" class="myfiles-browse-btn inline-block px-4 py-2 bg-slate-800 hover:bg-slate-750 text-white text-xs font-bold rounded-xl border border-slate-600 cursor-pointer transition shadow-sm">
                                <i class="fa-solid fa-paperclip mr-1.5 text-orange-400"></i> Browse File
                            </label>
                            <input type="file" id="file-upload-input" name="file" required accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png"
                                class="hidden" onchange="handleFileSelected(this)">
                            <p class="text-xs text-slate-400 mt-2" id="selected-file-label">
                                Accepted formats: PDF, Word (.doc, .docx), PowerPoint (.ppt, .pptx), Images
                            </p>
                        </div>

                        <!-- Progress Bar -->
                        <div id="progress-bar-container" class="hidden space-y-1.5 pt-2">
                            <div class="flex justify-between text-[11px] text-slate-400">
                                <span>Upload Progress</span>
                                <span id="upload-percentage" class="text-orange-400 font-bold">100% Ready</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-slate-800 overflow-hidden">
                                <div id="progress-bar" class="h-full bg-gradient-to-r from-orange-500 to-amber-400 w-full transition-all duration-300"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="upload-submit-btn" class="w-full py-3.5 px-4 font-bold text-white text-sm rounded-xl gradient-orange-btn shadow-lg cursor-pointer">
                        <i class="fa-solid fa-cloud-arrow-up mr-2"></i> Publish Material to MetaHub
                    </button>
                </form>
            @else
                <!-- Junior User Notice -->
                <div class="p-6 bg-sky-950/40 border border-sky-800/50 rounded-2xl text-center space-y-2">
                    <div class="w-12 h-12 rounded-2xl bg-sky-500/20 text-sky-400 flex items-center justify-center mx-auto text-xl">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <h4 class="text-sm font-bold text-sky-200">Junior Student Access (Semesters 1 – 4)</h4>
                    <p class="text-xs text-slate-300 max-w-md mx-auto leading-relaxed">
                        Junior students have full access to search, preview, download, and review any material on MetaHub. Material uploads are managed by Senior students (Semester 5+) and Alumni to guarantee quality.
                    </p>
                </div>
            @endif
        </div>
    </div>

</div>

<script>
    function switchTab(tab) {
        // Content divs
        document.getElementById('tab-content-downloads').classList.toggle('hidden', tab !== 'downloads');
        document.getElementById('tab-content-uploads').classList.toggle('hidden', tab !== 'uploads');
        document.getElementById('tab-content-new-upload').classList.toggle('hidden', tab !== 'new-upload');

        // Button styles
        const tabs = ['downloads', 'uploads', 'new-upload'];
        tabs.forEach(t => {
            const btn = document.getElementById('tab-btn-' + t);
            const extraMargin = t === 'new-upload' ? ' ml-auto sm:ml-0' : '';
            if (t === tab) {
                btn.className = 'myfiles-tab myfiles-tab-active px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition flex items-center gap-2 bg-slate-800 text-white border border-slate-700 shadow-sm cursor-pointer' + extraMargin;
            } else {
                btn.className = 'myfiles-tab px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition flex items-center gap-2 text-slate-400 hover:text-white hover:bg-slate-800/60 border border-transparent cursor-pointer' + extraMargin;
            }
        });
    }

    function handleFileSelected(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const sizeMB = (file.size / 1024 / 1024).toFixed(2);
            document.getElementById('selected-file-label').innerHTML = `<strong class="text-emerald-400"><i class="fa-solid fa-circle-check"></i> ${file.name}</strong> (${sizeMB} MB)`;
            document.getElementById('progress-bar-container').classList.remove('hidden');

            const titleInput = document.getElementById('upload-title');
            if (!titleInput.value) {
                titleInput.value = file.name.replace(/\.[^/.]+$/, "").replace(/[-_]/g, ' ');
            }
        }
    }

    function toggleSelectMode() {
        const checkboxes = document.querySelectorAll('.select-checkbox');
        const toolbar = document.getElementById('select-toolbar');
        const btn = document.getElementById('edit-select-btn');

        const isHidden = checkboxes[0]?.classList.contains('hidden');
        checkboxes.forEach(cb => cb.classList.toggle('hidden'));
        toolbar?.classList.toggle('hidden');
        if (btn) {
            btn.innerHTML = isHidden ? '<i class="fa-solid fa-check"></i> <span>Done</span>' : '<i class="fa-solid fa-list-check"></i> <span>Select Multiple</span>';
        }
    }

    function confirmDeleteSingle(id, title) {
        if (confirm("Are you sure you want to delete '" + title + "'?\n\n(Downloaded copies on students' devices remain preserved)")) {
            const form = document.getElementById('single-delete-form');
            form.action = '/materials/' + id;
            form.submit();
        }
    }
</script>
@endsection
