<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the User Account screen (SRS Diagram 3.8).
     */
    public function show(): View
    {
        $user = Auth::user();
        $totalUploads = $user->materials()->count();
        $totalDownloads = $user->downloads()->count();

        return view('profile.show', compact('user', 'totalUploads', 'totalDownloads'));
    }

    /**
     * Display Edit Profile screen (SRS Diagram 3.9).
     */
    public function edit(): View
    {
        $user = Auth::user();

        return view('profile.edit', compact('user'));
    }

    /**
     * Update user profile information (SRS UC003, FR003).
     */
    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'alpha_dash', Rule::unique('users')->ignore($user->id)],
            'matric_no' => ['nullable', 'string', 'max:30'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
                function (string $attribute, mixed $value, \Closure $fail) {
                    $domain = strtolower(substr(strrchr($value, '@'), 1));
                    $validDomains = ['siswa.upsi.edu.my', 'alumni.upsi.edu.my', 'upsi.edu.my'];
                    if (! in_array($domain, $validDomains, true)) {
                        $fail('The email must follow the institutional format (e.g., username@siswa.upsi.edu.my or @alumni.upsi.edu.my).');
                    }
                },
            ],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'faculty' => [
                'nullable',
                'string',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (! empty($value) && ! User::isMetaFaculty($value)) {
                        $fail('Faculty / Program must belong to the Faculty of Computing and Meta-Technology (META), UPSI.');
                    }
                },
            ],
            'semester' => ['nullable', 'integer', 'min:1', 'max:10'],
            'theme' => ['nullable', 'string', 'in:dark,light,system'],
            'bio' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        $user->name = $validated['name'];
        $user->username = strtolower($validated['username']);
        $user->matric_no = ! empty($validated['matric_no']) ? strtoupper(trim($validated['matric_no'])) : $user->matric_no;
        $user->email = strtolower($validated['email']);
        if (! empty($validated['faculty'])) {
            $user->faculty = $validated['faculty'];
        }
        if (! empty($validated['theme'])) {
            $user->theme = $validated['theme'];
        }
        $user->bio = $validated['bio'] ?? $user->bio;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        if ($request->filled('semester')) {
            $user->semester = (int) $request->semester;
        }

        // Re-evaluate role based on matric number or email
        $user->role = User::determineRole($user->matric_no, $user->email, $user->semester);

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        $user->save();

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully!');
    }

    /**
     * Quick toggle or update theme.
     */
    public function updateTheme(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'theme' => ['required', 'string', 'in:dark,light,system'],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $user->theme = $validated['theme'];
        $user->save();

        session(['theme' => $validated['theme']]);

        return redirect()->back();
    }

    /**
     * Clear Application Cache as shown in Diagram 3.8.
     */
    public function clearCache(): RedirectResponse
    {
        try {
            Artisan::call('view:clear');
            Artisan::call('cache:clear');
        } catch (\Exception $e) {
            // Ignore if in restricted environment
        }

        return redirect()->route('profile.show')->with('success', 'Cache cleared successfully!');
    }
}
