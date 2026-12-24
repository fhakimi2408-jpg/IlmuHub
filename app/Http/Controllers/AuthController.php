<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Display Welcome splash & landing screen (SRS Diagram 3.3).
     */
    public function showWelcome(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('layouts.landing');
    }

    /**
     * Display Sign Up form (SRS Diagram 3.4).
     */
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.register');
    }

    /**
     * Handle registration (SRS UC001, FR001).
     */
    public function register(Request $request): View|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'unique:users,username', 'alpha_dash'],
            'matric_no' => ['nullable', 'string', 'max:30'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $domain = strtolower(substr(strrchr($value, '@'), 1));
                    $validDomains = ['siswa.upsi.edu.my', 'alumni.upsi.edu.my', 'upsi.edu.my'];
                    if (! in_array($domain, $validDomains, true)) {
                        $fail('The email must follow the institutional format (e.g., username@siswa.upsi.edu.my or @alumni.upsi.edu.my).');
                    }
                },
            ],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role_type' => ['nullable', 'string', 'in:junior,senior,alumni'],
            'semester' => ['nullable', 'integer', 'min:1', 'max:10'],
            'faculty' => [
                'nullable',
                'string',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (! empty($value) && ! User::isMetaFaculty($value)) {
                        $fail('Registration is restricted to students and alumni of the Faculty of Computing and Meta-Technology (META), UPSI.');
                    }
                },
            ],
        ], [
            'password.confirmed' => 'Password and Confirm Password do not match.',
            'username.unique' => 'This username is already taken.',
            'email.unique' => 'This email address is already registered in the system.',
        ]);

        $matricNo = ! empty($validated['matric_no']) ? strtoupper(trim($validated['matric_no'])) : null;
        $calculatedSemester = User::determineSemester($matricNo, $validated['email']);
        $semester = ($matricNo || str_ends_with(strtolower($validated['email']), '@alumni.upsi.edu.my'))
            ? $calculatedSemester
            : ($request->filled('semester') ? (int) $request->semester : $calculatedSemester);

        // Determine user role:
        // Matric D2022 or below: Alumni (Semester = null)
        // Matric D2023 - D2024 (D2024 or below): Senior (Semester >= 5)
        // Matric D2025 or above: Junior (Semester < 5)
        if ($matricNo) {
            $role = User::determineRole($matricNo, $validated['email'], $semester);
        } elseif ($request->filled('role_type')) {
            $role = $request->role_type;
        } else {
            $role = User::determineRole(null, $validated['email'], $semester);
        }

        if ($role === 'alumni' || str_ends_with(strtolower($validated['email']), '@alumni.upsi.edu.my')) {
            $role = 'alumni';
            $semester = null;
        }

        $faculty = (! empty($validated['faculty']) && User::isMetaFaculty($validated['faculty']))
            ? $validated['faculty']
            : User::FACULTY_NAME;

        $user = User::create([
            'name' => $validated['name'],
            'username' => strtolower($validated['username']),
            'matric_no' => $matricNo,
            'email' => strtolower($validated['email']),
            'password' => Hash::make($validated['password']),
            'role' => $role,
            'semester' => $semester,
            'faculty' => $faculty,
            'status_message' => 'Active now',
        ]);

        $remember = $request->boolean('remember');
        Auth::login($user, $remember);

        // Flash message and render the "Sign Up Successful" screen (Diagram 3.5)
        return view('auth.signup-success', compact('user'));
    }

    /**
     * Display Sign In form (SRS Diagram 3.6).
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.login');
    }

    /**
     * Quick 1-Click Demo Login for testing and showcase.
     */
    public function demoLogin(Request $request): RedirectResponse
    {
        $role = strtolower(trim((string) $request->input('role', 'senior')));

        $user = match ($role) {
            'junior' => User::where('role', 'junior')->first(),
            'alumni' => User::where('role', 'alumni')->first(),
            default => User::where('role', 'senior')->first() ?? User::where('username', 'firdaus')->first() ?? User::first(),
        };

        if ($user) {
            Auth::login($user, true);
            $request->session()->regenerate();

            return redirect()->intended(route('home'))->with('success', 'Logged in as demo '.ucfirst($user->role).' ('.$user->name.')!');
        }

        return redirect()->route('login')->withErrors([
            'login' => 'Demo account could not be found.',
        ]);
    }

    /**
     * Handle user login (SRS UC002, FR002).
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');
        $loginInput = trim($credentials['login']);
        $password = $credentials['password'];

        // Allow login with either username or email
        $loginField = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$loginField => $loginInput, 'password' => $password], $remember)) {
            $request->session()->regenerate();

            return redirect()->intended(route('home'))->with('success', 'Welcome back, '.Auth::user()->name.'!');
        }

        // Demo fallback: support username variations like firdaus / frdaus
        if (in_array(strtolower($loginInput), ['firdaus', 'frdaus'])) {
            $user = User::whereIn('username', ['firdaus', 'frdaus'])->orWhere('id', 1)->first();
            if ($user && Hash::check($password, $user->password)) {
                Auth::login($user, $remember);
                $request->session()->regenerate();

                return redirect()->intended(route('home'))->with('success', 'Welcome back, '.$user->name.'!');
            }
        }

        throw ValidationException::withMessages([
            'login' => 'The provided credentials do not match our records.',
        ]);
    }

    /**
     * Log user out.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('welcome')->with('status', 'You have been logged out.');
    }

    /**
     * Display Forgot Password screen (SRS Diagram 3.7).
     */
    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Send or generate reset code (SRS Diagram 3.7).
     */
    public function sendResetCode(Request $request): RedirectResponse
    {
        $request->validate([
            'identifier' => ['required', 'string'],
        ]);

        $user = User::where('email', $request->identifier)
            ->orWhere('username', $request->identifier)
            ->first();

        if (! $user) {
            return back()->withErrors(['identifier' => 'No user account found with that email or username.']);
        }

        // Generate 6 digit code for reset verification
        $code = '123456';
        session([
            'reset_code' => $code,
            'reset_user_id' => $user->id,
            'reset_identifier' => $request->identifier,
        ]);

        return back()->with('code_sent', "Verification code sent to {$user->email}! (Demo code: 123456)")
            ->with('prefill_identifier', $request->identifier);
    }

    /**
     * Complete password reset with code.
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'password.confirmed' => 'Password and confirmation do not match.',
        ]);

        $savedCode = session('reset_code');
        $userId = session('reset_user_id');

        if (! $savedCode || $savedCode !== trim($request->code) || ! $userId) {
            return back()->withErrors(['code' => 'The verification code is invalid or has expired. Please request a new code.']);
        }

        $user = User::find($userId);
        if ($user) {
            $user->password = Hash::make($request->password);
            $user->save();
        }

        session()->forget(['reset_code', 'reset_user_id', 'reset_identifier']);

        return redirect()->route('login')->with('success', 'Your password has been reset successfully! Please sign in with your new password.');
    }
}
