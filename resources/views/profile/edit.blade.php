@extends('layouts.app')

@section('title', 'Edit Profile')
@section('subtitle', 'Update your personal details, academic status, avatar, and password')

@section('content')
<div class="max-w-3xl space-y-6 animate-fade-in pb-8">

    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-slate-800/80 shadow-2xl relative overflow-hidden">
        <div class="absolute -top-12 -right-12 w-44 h-44 bg-orange-600/15 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Header -->
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-800/80">
            <div class="flex items-center gap-3">
                <a href="{{ route('profile.show') }}" class="p-2 text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition">
                    <i class="fa-solid fa-arrow-left text-sm"></i>
                </a>
                <div>
                    <h2 class="text-lg font-extrabold text-white tracking-tight">Edit Academic Profile</h2>
                    <p class="text-xs text-slate-400">Keep your course information and student bio up to date</p>
                </div>
            </div>
            <a href="{{ route('profile.show') }}" class="text-xs font-bold text-slate-400 hover:text-white">
                Cancel
            </a>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- ═══ AVATAR UPLOAD SECTION ═══ -->
            <div class="p-4 rounded-2xl bg-slate-900/80 border border-slate-800 flex flex-col sm:flex-row items-center gap-5">
                <div class="relative group cursor-pointer shrink-0" onclick="document.getElementById('avatar-input').click()">
                    <img id="avatar-preview" src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                        class="w-20 h-20 rounded-2xl ring-2 ring-orange-500/80 object-cover shadow-xl">
                    <div class="absolute inset-0 rounded-2xl bg-black/60 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                        <i class="fa-solid fa-camera text-white text-base"></i>
                    </div>
                </div>

                <div class="text-center sm:text-left space-y-1">
                    <h4 class="text-sm font-bold text-white">Profile Photo</h4>
                    <p class="text-xs text-slate-400">PNG, JPG, or GIF up to 5MB. Click below to select a new image.</p>
                    <button type="button" onclick="document.getElementById('avatar-input').click()"
                        class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-orange-400 text-xs font-bold rounded-xl border border-slate-700 transition inline-flex items-center gap-1.5 mt-1">
                        <i class="fa-solid fa-image text-xs"></i> Change Avatar
                    </button>
                    <input type="file" id="avatar-input" name="avatar" class="hidden" accept="image/*"
                        onchange="if (this.files && this.files[0]) { document.getElementById('avatar-preview').src = URL.createObjectURL(this.files[0]); }">
                </div>
            </div>

            <!-- ═══ BASIC INFORMATION ═══ -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-bold text-slate-300 mb-1.5">Full Name *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full px-4 py-2.5 bg-slate-950/80 border border-slate-700/80 rounded-xl text-sm text-white focus:outline-none focus:border-orange-500 transition">
                </div>

                <div>
                    <label for="username" class="block text-xs font-bold text-slate-300 mb-1.5">Username *</label>
                    <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" required
                        class="w-full px-4 py-2.5 bg-slate-950/80 border border-slate-700/80 rounded-xl text-sm text-white focus:outline-none focus:border-orange-500 font-mono transition">
                </div>
            </div>

            <!-- ═══ APPEARANCE / THEME PREFERENCE ═══ -->
            <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800 space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-300 flex items-center gap-2">
                            <i class="fa-solid fa-palette text-orange-400"></i> Appearance & Theme
                        </h4>
                        <p class="text-xs text-slate-400 mt-0.5">Choose your preferred visual theme for the interface.</p>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3 pt-1">
                    <!-- Dark Mode Option -->
                    <label class="cursor-pointer">
                        <input type="radio" name="theme" value="dark" class="peer sr-only" {{ old('theme', $user->theme ?? 'dark') === 'dark' ? 'checked' : '' }}>
                        <div class="p-3.5 rounded-xl border border-slate-800 bg-slate-950/80 text-center transition-all peer-checked:border-orange-500 peer-checked:bg-orange-500/10 peer-checked:ring-1 peer-checked:ring-orange-500 hover:border-slate-700">
                            <i class="fa-solid fa-moon text-lg text-amber-400 mb-1.5 block"></i>
                            <span class="text-xs font-bold text-white block">Dark</span>
                            <span class="text-[10px] text-slate-400">Night mode</span>
                        </div>
                    </label>

                    <!-- Light Mode Option -->
                    <label class="cursor-pointer">
                        <input type="radio" name="theme" value="light" class="peer sr-only" {{ old('theme', $user->theme) === 'light' ? 'checked' : '' }}>
                        <div class="p-3.5 rounded-xl border border-slate-800 bg-slate-950/80 text-center transition-all peer-checked:border-orange-500 peer-checked:bg-orange-500/10 peer-checked:ring-1 peer-checked:ring-orange-500 hover:border-slate-700">
                            <i class="fa-solid fa-sun text-lg text-amber-400 mb-1.5 block"></i>
                            <span class="text-xs font-bold text-white block">Light</span>
                            <span class="text-[10px] text-slate-400">Day mode</span>
                        </div>
                    </label>

                    <!-- System Default Option -->
                    <label class="cursor-pointer">
                        <input type="radio" name="theme" value="system" class="peer sr-only" {{ old('theme', $user->theme) === 'system' ? 'checked' : '' }}>
                        <div class="p-3.5 rounded-xl border border-slate-800 bg-slate-950/80 text-center transition-all peer-checked:border-orange-500 peer-checked:bg-orange-500/10 peer-checked:ring-1 peer-checked:ring-orange-500 hover:border-slate-700">
                            <i class="fa-solid fa-desktop text-lg text-sky-400 mb-1.5 block"></i>
                            <span class="text-xs font-bold text-white block">System</span>
                            <span class="text-[10px] text-slate-400">Match device</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Email & Matric Number -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-300 mb-1.5">UPSI Email Address *</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full px-4 py-2.5 bg-slate-950/80 border border-slate-700/80 rounded-xl text-sm text-white focus:outline-none focus:border-orange-500 transition">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="matric_no" class="block text-xs font-bold text-slate-300">
                            Matric Number
                        </label>
                        <span id="role-badge-preview" class="text-[10px] font-bold px-2 py-0.2 rounded-full bg-slate-800 text-slate-400 border border-slate-700">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>
                    <input type="text" id="matric_no" name="matric_no" value="{{ old('matric_no', $user->matric_no) }}" placeholder="e.g. D2024109876"
                        oninput="detectRoleFromMatric(this.value)"
                        class="w-full px-4 py-2.5 bg-slate-950/80 border border-slate-700/80 rounded-xl text-sm text-white focus:outline-none focus:border-orange-500 font-mono uppercase transition">
                    <p class="text-[10px] text-slate-400 mt-1">
                        D2022 & below = Alumni | D2023-D2024 = Senior | D2025 & above = Junior
                    </p>
                </div>
            </div>

            <!-- Faculty & Semester -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="faculty" class="block text-xs font-bold text-slate-300 mb-1.5">META Program</label>
                    <select id="faculty" name="faculty"
                        class="w-full px-4 py-2.5 bg-slate-950/80 border border-slate-700/80 rounded-xl text-sm text-white focus:outline-none focus:border-orange-500">
                        @foreach(\App\Models\User::META_PROGRAMS as $progKey => $progLabel)
                            <option value="{{ $progLabel }}"
                                {{ (old('faculty', $user->faculty) == $progLabel || str_contains(old('faculty', $user->faculty ?? ''), $progKey)) ? 'selected' : '' }}>
                                {{ $progLabel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="semester" class="block text-xs font-bold text-slate-300 mb-1.5">Current Semester</label>
                    <select id="semester" name="semester"
                        class="w-full px-4 py-2.5 bg-slate-950/80 border border-slate-700/80 rounded-xl text-sm text-white focus:outline-none focus:border-orange-500">
                        <option value="">None (Alumni)</option>
                        @for($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}" {{ (old('semester', $user->semester) == $i) ? 'selected' : '' }}>
                                Semester {{ $i }} {{ $i >= 5 ? '(Senior)' : '(Junior)' }}
                            </option>
                        @endfor
                    </select>
                </div>
            </div>

            <!-- Bio / Status message -->
            <div>
                <label for="bio" class="block text-xs font-bold text-slate-300 mb-1.5">Bio / Status Message</label>
                <input type="text" id="bio" name="bio" value="{{ old('bio', $user->bio ?? $user->status_message) }}" placeholder="e.g. 3rd year Software Engineering student"
                    class="w-full px-4 py-2.5 bg-slate-950/80 border border-slate-700/80 rounded-xl text-sm text-white focus:outline-none focus:border-orange-500 transition">
            </div>

            <!-- ═══ PASSWORD UPDATE (OPTIONAL) ═══ -->
            <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800 space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Security / Change Password (Optional)</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <input type="password" id="password" name="password" placeholder="New password"
                            class="w-full px-4 py-2 bg-slate-950 border border-slate-700 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-orange-500">
                    </div>
                    <div>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm new password"
                            class="w-full px-4 py-2 bg-slate-950 border border-slate-700 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-orange-500">
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('profile.show') }}" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold rounded-xl transition">
                    Discard Changes
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl font-bold text-xs sm:text-sm text-white gradient-orange-btn shadow-lg">
                    <i class="fa-solid fa-floppy-disk mr-1.5"></i> Save Profile Changes
                </button>
            </div>
        </form>
    </div>

</div>

<script>
    function detectRoleFromMatric(matric) {
        const badge = document.getElementById('role-badge-preview');
        const semSelect = document.getElementById('semester');
        if (!matric || !badge) return;

        const match = matric.match(/[a-zA-Z]*(\d{4})/);
        if (match) {
            const year = parseInt(match[1], 10);
            if (year >= 2000 && year <= 2099) {
                if (year <= 2022) {
                    badge.className = 'text-[10px] font-bold px-2 py-0.2 rounded-full bg-purple-950 text-purple-300 border border-purple-700/60 shadow-sm';
                    badge.innerHTML = '🟣 Alumni (≤ D2022)';
                } else if (year >= 2025) {
                    badge.className = 'text-[10px] font-bold px-2 py-0.2 rounded-full bg-sky-950 text-sky-300 border border-sky-700/60 shadow-sm';
                    badge.innerHTML = '🔵 Junior Student (≥ D2025)';
                } else { // 2023 or 2024
                    badge.className = 'text-[10px] font-bold px-2 py-0.2 rounded-full bg-amber-950 text-amber-300 border border-amber-700/60 shadow-sm';
                    badge.innerHTML = '🟢 Senior Student (D2023-D2024)';
                }
            }
        }
    }
</script>
@endsection
