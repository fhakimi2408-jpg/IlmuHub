@extends('layouts.app')

@section('title', 'Create an Account')

@section('content')
<div class="flex items-center justify-center min-h-[82vh] py-4 px-2">
    <div class="w-full max-w-sm bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800/80 rounded-3xl p-6 shadow-2xl relative overflow-hidden">
        <!-- Orange Glow -->
        <div class="absolute -top-12 -right-12 w-40 h-40 bg-orange-600/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="text-center mb-5">
            <h2 class="text-2xl font-bold text-white tracking-tight">Create an Account</h2>
            <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                Enter your username, email & password. If you forgot it, then you have to do forgot password.
            </p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-3.5">
            @csrf

            <!-- Full Name -->
            <div>
                <label for="name" class="block text-xs font-medium text-slate-300 mb-1">Full Name</label>
                <div class="relative">
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                        placeholder="e.g. Sayed Aiman"
                        class="w-full px-3.5 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition">
                </div>
            </div>

            <!-- Username -->
            <div>
                <label for="username" class="block text-xs font-medium text-slate-300 mb-1">Username</label>
                <div class="relative">
                    <input type="text" id="username" name="username" value="{{ old('username') }}" required
                        placeholder="e.g. aiman"
                        class="w-full px-3.5 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition">
                </div>
            </div>

            <!-- Institutional Email -->
            <div>
                <label for="email" class="block text-xs font-medium text-slate-300 mb-1">
                    UPSI Email <span class="text-[10px] text-orange-400">(@siswa.upsi.edu.my)</span>
                </label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    placeholder="d092010044@siswa.upsi.edu.my"
                    class="w-full px-3.5 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition">
            </div>

            <!-- Semester & Faculty (Determines Junior vs Senior per SRS Section 2.3.1) -->
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label for="semester" class="block text-xs font-medium text-slate-300 mb-1">Semester</label>
                    <select id="semester" name="semester"
                        class="w-full px-3 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-orange-500">
                        <option value="1">Sem 1 (Junior)</option>
                        <option value="2">Sem 2 (Junior)</option>
                        <option value="3">Sem 3 (Junior)</option>
                        <option value="4">Sem 4 (Junior)</option>
                        <option value="5" selected>Sem 5 (Senior)</option>
                        <option value="6">Sem 6 (Senior)</option>
                        <option value="7">Sem 7 (Senior)</option>
                        <option value="8">Sem 8 (Senior)</option>
                    </select>
                </div>
                <div>
                    <label for="role_type" class="block text-xs font-medium text-slate-300 mb-1">Role Type</label>
                    <select id="role_type" name="role_type"
                        class="w-full px-3 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-orange-500">
                        <option value="junior">Junior Student</option>
                        <option value="senior" selected>Senior Student</option>
                        <option value="alumni">Alumni</option>
                    </select>
                </div>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-xs font-medium text-slate-300 mb-1">Password</label>
                <input type="password" id="password" name="password" required
                    placeholder="••••••••"
                    class="w-full px-3.5 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition">
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-xs font-medium text-slate-300 mb-1">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                    placeholder="••••••••"
                    class="w-full px-3.5 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition">
            </div>

            <!-- Remember me (SRS Diagram 3.4) -->
            <div class="flex items-center pt-1">
                <label class="flex items-center gap-2 cursor-pointer text-xs text-slate-300">
                    <input type="checkbox" name="remember" value="1" checked
                        class="rounded bg-slate-800 border-slate-700 text-orange-500 focus:ring-orange-500">
                    <span>Remember me</span>
                </label>
            </div>

            <!-- Submit Button (SRS Font Type: Fredoka, Background: #ea5d06) -->
            <button type="submit" class="w-full py-3 px-4 font-bold text-white rounded-xl gradient-orange-btn">
                Sign Up
            </button>
        </form>

        <div class="text-center mt-5 pt-4 border-t border-slate-800/80">
            <p class="text-xs text-slate-400">
                Already have an account? 
                <a href="{{ route('login') }}" class="text-orange-400 hover:text-orange-300 font-semibold underline ml-1">
                    Sign in here
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
