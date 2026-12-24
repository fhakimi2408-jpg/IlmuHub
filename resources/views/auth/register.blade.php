@extends('layouts.auth')

@section('title', 'Create Account')

@section('content')
{{-- Heading --}}
<div class="mb-5">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-orange-500/15 text-orange-400 border border-orange-500/30 mb-3 shadow-sm">
        <i class="fa-solid fa-microchip"></i>
        <span>Exclusive to META UPSI (FKMT)</span>
    </div>
    <h2 class="text-3xl font-extrabold text-white tracking-tight">Create your account</h2>
    <p class="text-slate-400 text-sm mt-1">Join MetaHub with your UPSI META student credentials</p>
</div>

{{-- Form --}}
<form action="{{ route('register') }}" method="POST" class="space-y-4">
    @csrf

    {{-- Full Name --}}
    <div>
        <label for="name" class="label">Full Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required
               placeholder="e.g. Sayed Aiman bin Abdullah"
               class="field">
    </div>

    {{-- Username --}}
    <div>
        <label for="username" class="label">Username</label>
        <div class="field-icon">
            <i class="fa-solid fa-at icon"></i>
            <input type="text" id="username" name="username" value="{{ old('username') }}" required
                   placeholder="e.g. aiman"
                   class="field">
        </div>
    </div>

    {{-- Matric Number (Auto Determines Senior / Junior / Alumni and Semester) --}}
    <div>
        <div class="flex items-center justify-between mb-1.5">
            <label for="matric_no" class="label" style="margin-bottom:0;">
                Matric Number <span class="text-orange-400 font-normal">(e.g. D2024109876, D2025...)</span>
            </label>
            <span id="role-badge-preview" class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-slate-800 text-slate-400 border border-slate-700">
                Auto-assigned
            </span>
        </div>
        <div class="field-icon">
            <i class="fa-solid fa-id-card icon"></i>
            <input type="text" id="matric_no" name="matric_no" value="{{ old('matric_no') }}"
                   placeholder="e.g. D2024109876"
                   oninput="detectRoleAndSemester(this.value)"
                   class="field uppercase">
        </div>
        <p class="text-[11px] text-slate-400 mt-1" id="role-hint">
            💡 D2022 & below = <strong>Alumni</strong> | D2023–D2024 = <strong>Senior</strong> | D2025 & above = <strong>Junior</strong>
        </p>
    </div>

    {{-- Email --}}
    <div>
        <label for="email" class="label">
            UPSI Email
            <span class="text-orange-400 font-normal">(@siswa.upsi.edu.my or @alumni.upsi.edu.my)</span>
        </label>
        <div class="field-icon">
            <i class="fa-solid fa-envelope icon"></i>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                   placeholder="d2024109876@siswa.upsi.edu.my"
                   oninput="if (!document.getElementById('matric_no').value) detectRoleAndSemesterFromEmail(this.value)"
                   class="field">
        </div>
    </div>

    {{-- Semester & Faculty --}}
    <div class="grid grid-cols-2 gap-3">
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="semester_display" class="label" style="margin-bottom:0;">Semester</label>
                <span id="sem-auto-badge" class="text-[10px] font-bold text-orange-400">Auto-filled</span>
            </div>
            <input type="text" id="semester_display" readonly
                   value="Semester 5 (Senior)"
                   class="field bg-slate-900/90 text-slate-300 border-slate-700/80 cursor-default select-none focus:outline-none focus:border-slate-700">
            <input type="hidden" id="semester" name="semester" value="{{ old('semester', '5') }}">
        </div>
        <div>
            <label for="faculty" class="label">META Program</label>
            <select id="faculty" name="faculty" class="field" style="cursor:pointer;">
                @foreach(\App\Models\User::META_PROGRAMS as $progKey => $progLabel)
                    <option value="{{ $progLabel }}" {{ old('faculty', 'Software Engineering (AC10)') == $progLabel ? 'selected' : '' }}>
                        {{ $progLabel }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Password --}}
    <div>
        <label for="password" class="label">Password</label>
        <div class="field-icon">
            <i class="fa-solid fa-lock icon"></i>
            <input type="password" id="password" name="password" required
                   placeholder="Minimum 6 characters"
                   class="field">
        </div>
    </div>

    {{-- Confirm Password --}}
    <div>
        <label for="password_confirmation" class="label">Confirm Password</label>
        <div class="field-icon">
            <i class="fa-solid fa-shield-halved icon"></i>
            <input type="password" id="password_confirmation" name="password_confirmation" required
                   placeholder="Re-enter password"
                   class="field">
        </div>
    </div>

    {{-- Remember me --}}
    <label class="flex items-center gap-2.5 cursor-pointer text-sm text-slate-300 select-none pt-1">
        <input type="checkbox" name="remember" value="1" checked
               class="rounded bg-slate-800 border-slate-600 text-orange-500 focus:ring-orange-500 focus:ring-offset-slate-900">
        <span>Remember me</span>
    </label>

    {{-- Submit --}}
    <button type="submit"
            class="w-full py-3.5 px-4 font-bold text-white text-sm rounded-2xl gradient-orange-btn">
        <i class="fa-solid fa-user-plus mr-2"></i>Create Account
    </button>
</form>

{{-- Login link --}}
<p class="text-center text-sm text-slate-400 mt-6">
    Already have an account?
    <a href="{{ route('login') }}" class="text-orange-400 hover:text-orange-300 font-semibold ml-1 transition">
        Sign in →
    </a>
</p>

<script>
    function detectRoleAndSemester(matric) {
        const badge = document.getElementById('role-badge-preview');
        const semBadge = document.getElementById('sem-auto-badge');
        const semInput = document.getElementById('semester');
        const semDisplay = document.getElementById('semester_display');
        if (!matric) return;

        const match = matric.match(/[a-zA-Z]*(\d{4})/);
        if (match) {
            const year = parseInt(match[1], 10);
            if (year >= 2000 && year <= 2099) {
                if (year <= 2022) {
                    badge.className = 'text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-purple-950 text-purple-300 border border-purple-700/60 shadow-sm';
                    badge.innerHTML = '🟣 Alumni (≤ D2022)';
                    if (semInput) semInput.value = "";
                    if (semDisplay) semDisplay.value = "None (Alumni / Graduated)";
                    if (semBadge) semBadge.textContent = 'Alumni';
                } else if (year >= 2025) {
                    badge.className = 'text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-sky-950 text-sky-300 border border-sky-700/60 shadow-sm';
                    badge.innerHTML = '🔵 Junior Student (≥ D2025)';
                    const semVal = (year === 2025) ? "2" : "1";
                    if (semInput) semInput.value = semVal;
                    if (semDisplay) semDisplay.value = 'Semester ' + semVal + ' (Junior)';
                    if (semBadge) semBadge.textContent = 'Sem ' + semVal;
                } else { // 2023 or 2024
                    badge.className = 'text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-amber-950 text-amber-300 border border-amber-700/60 shadow-sm';
                    badge.innerHTML = '🟢 Senior Student (D2023-D2024)';
                    const semVal = (year === 2024) ? "5" : "6";
                    if (semInput) semInput.value = semVal;
                    if (semDisplay) semDisplay.value = 'Semester ' + semVal + ' (Senior)';
                    if (semBadge) semBadge.textContent = 'Sem ' + semVal;
                }
            }
        }
    }

    function detectRoleAndSemesterFromEmail(email) {
        if (!email) return;
        const badge = document.getElementById('role-badge-preview');
        const semInput = document.getElementById('semester');
        const semDisplay = document.getElementById('semester_display');
        const semBadge = document.getElementById('sem-auto-badge');

        if (email.endsWith('@alumni.upsi.edu.my')) {
            badge.className = 'text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-purple-950 text-purple-300 border border-purple-700/60';
            badge.innerHTML = '🟣 Alumni (@alumni)';
            if (semInput) semInput.value = "";
            if (semDisplay) semDisplay.value = "None (Alumni / Graduated)";
            if (semBadge) semBadge.textContent = 'Alumni';
        } else {
            const prefix = email.split('@')[0];
            detectRoleAndSemester(prefix);
        }
    }

    // Run on load if old input exists
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('matric_no');
        if (input && input.value) {
            detectRoleAndSemester(input.value);
        } else {
            const emailInput = document.getElementById('email');
            if (emailInput && emailInput.value) {
                detectRoleAndSemesterFromEmail(emailInput.value);
            }
        }
    });
</script>
@endsection
