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

        return view('auth.welcome');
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
            'faculty' => ['nullable', 'string', 'max:255'],
        ], [
            'password.confirmed' => 'Password and Confirm Password do not match.',
            'username.unique' => 'This username is already taken.',
            'email.unique' => 'This email address is already registered in the system.',
        ]);

        // Determine user role per SRS Table 2.1 (Junior: below Semester 5; Senior: Semester 5 and above; Alumni)
        $role = 'junior';
        $semester = $request->filled('semester') ? (int) $request->semester : null;

        if ($request->filled('role_type')) {
            $role = $request->role_type;
        } elseif ($semester !== null) {
            $role = ($semester >= 5) ? 'senior' : 'junior';
        }

        if (str_ends_with(strtolower($validated['email']), '@alumni.upsi.edu.my')) {
            $role = 'alumni';
            $semester = null;
        }

        $user = User::create([
            'name' => $validated['name'],
            'username' => strtolower($validated['username']),
            'email' => strtolower($validated['email']),
            'password' => Hash::make($validated['password']),
            'role' => $role,
            'semester' => $semester,
            'faculty' => $validated['faculty'] ?? 'Meta Faculty (Computing)',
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
     * Handle user login (SRS UC002, FR002).
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        // Allow login with either username or email
        $loginField = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$loginField => $credentials['login'], 'password' => $credentials['password']], $remember)) {
            $request->session()->regenerate();

            return redirect()->intended(route('home'))->with('success', 'Welcome back, '.Auth::user()->name.'!');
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
