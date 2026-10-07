@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div class="flex items-center justify-center min-h-[78vh] py-6 px-2">
    <div class="w-full max-w-sm bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800/80 rounded-3xl p-6 shadow-2xl relative">
        <!-- Glow -->
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-orange-600/20 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Header (SRS Diagram 3.9) -->
        <div class="flex items-center justify-between mb-5 pb-3 border-b border-slate-800/80">
            <a href="{{ route('profile.show') }}" class="text-slate-400 hover:text-white p-1">
                <i class="fa-solid fa-arrow-left text-sm"></i>
            </a>
            <h2 class="text-lg font-bold text-white tracking-tight">Edit Profile</h2>
            <div class="w-6"></div>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
            @csrf

            <!-- Edit Picture (SRS Diagram 3.9) -->
            <div class="flex flex-col items-center justify-center mb-4">
                <div class="relative group cursor-pointer" onclick="document.getElementById('avatar-input').click()">
                    <img id="avatar-preview" src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                        class="w-20 h-20 rounded-full ring-2 ring-orange-500 object-cover shadow-lg">
                    <div class="absolute inset-0 rounded-full bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                        <i class="fa-solid fa-camera text-white text-base"></i>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('avatar-input').click()"
                    class="mt-2 text-xs font-semibold text-orange-400 hover:text-orange-300">
                    Edit Picture
                </button>
                <input type="file" id="avatar-input" name="avatar" class="hidden" accept="image/*"
                    onchange="if (this.files && this.files[0]) { document.getElementById('avatar-preview').src = URL.createObjectURL(this.files[0]); }">
            </div>

            <!-- Full Name -->
            <div>
                <label for="name" class="block text-xs font-medium text-slate-300 mb-1">Full Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                    class="w-full px-3.5 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-orange-500">
            </div>

            <!-- Username -->
            <div>
                <label for="username" class="block text-xs font-medium text-slate-300 mb-1">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" required
                    class="w-full px-3.5 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-orange-500">
            </div>

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-xs font-medium text-slate-300 mb-1">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="w-full px-3.5 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-orange-500">
            </div>

            <!-- Semester & Faculty -->
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label for="semester" class="block text-xs font-medium text-slate-300 mb-1">Semester</label>
                    <select id="semester" name="semester"
                        class="w-full px-3 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-orange-500">
                        <option value="">None (Alumni)</option>
                        @for($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}" {{ (old('semester', $user->semester) == $i) ? 'selected' : '' }}>
                                Sem {{ $i }} {{ $i >= 5 ? '(Senior)' : '(Junior)' }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label for="faculty" class="block text-xs font-medium text-slate-300 mb-1">Faculty</label>
                    <input type="text" id="faculty" name="faculty" value="{{ old('faculty', $user->faculty) }}"
                        class="w-full px-3 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-orange-500">
                </div>
            </div>

            <!-- Bio -->
            <div>
                <label for="bio" class="block text-xs font-medium text-slate-300 mb-1">Bio / Status</label>
                <textarea id="bio" name="bio" rows="2"
                    class="w-full px-3.5 py-2 bg-slate-800/80 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-orange-500">{{ old('bio', $user->bio) }}</textarea>
            </div>

            <!-- Change Password (Optional) -->
            <div>
                <label for="password" class="block text-xs font-medium text-slate-300 mb-1">Change Password (leave blank to keep)</label>
                <input type="password" id="password" name="password" placeholder="New password"
                    class="w-full px-3.5 py-2 bg-slate-800/80 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-orange-500">
            </div>

            <div>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm new password"
                    class="w-full px-3.5 py-2 bg-slate-800/80 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-orange-500">
            </div>

            <!-- Save Changes Button (Diagram 3.9) -->
            <button type="submit" class="w-full py-3 px-4 font-bold text-white rounded-xl gradient-orange-btn mt-3">
                Save Changes
            </button>
        </form>
    </div>
</div>
@endsection
