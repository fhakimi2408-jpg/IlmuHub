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
            'faculty' => ['nullable', 'string', 'max:255'],
            'semester' => ['nullable', 'integer', 'min:1', 'max:10'],
            'bio' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        $user->name = $validated['name'];
        $user->username = strtolower($validated['username']);
        $user->email = strtolower($validated['email']);
        $user->faculty = $validated['faculty'] ?? $user->faculty;
        $user->bio = $validated['bio'] ?? $user->bio;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        if ($request->filled('semester')) {
            $user->semester = (int) $request->semester;
            // Update role if user is student
            if ($user->role !== 'alumni' && $user->role !== 'admin') {
                $user->role = ($user->semester >= 5) ? 'senior' : 'junior';
            }
        }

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
