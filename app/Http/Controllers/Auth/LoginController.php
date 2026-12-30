<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\FirebaseAuthService;
use App\Services\TurnstileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request, TurnstileService $turnstile): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!$turnstile->verify($request->input('cf-turnstile-response'), $request->ip())) {
            return back()
                ->withErrors(['cf-turnstile-response' => 'Please complete the security verification check.'])
                ->onlyInput('email');
        }

        $remember = $request->boolean('remember');

        if (!Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors(['email' => 'These credentials do not match our records.'])
                ->onlyInput('email');
        }

        $user = Auth::user();
        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Your account is currently deactivated. Contact an administrator.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();

        ActivityLogger::log('auth.login', $user->name . ' signed in to the Nexvearo console.', $user, [], $user);

        return redirect()->intended(route('dashboard'));
    }

    public function firebaseGoogleLogin(Request $request, FirebaseAuthService $firebase): JsonResponse
    {
        $validated = $request->validate([
            'id_token' => ['required', 'string'],
        ]);

        $verified = $firebase->verifyIdToken($validated['id_token']);

        if (!$verified) {
            return response()->json([
                'ok' => false,
                'message' => 'Google sign-in verification failed. Please try again.',
            ], 422);
        }

        $user = User::where('firebase_uid', $verified['uid'])
            ->orWhere('email', $verified['email'])
            ->first();

        if (!$user) {
            $user = User::create([
                'name' => $verified['name'] ?: 'Nexvearo User',
                'email' => $verified['email'],
                'firebase_uid' => $verified['uid'],
                'password' => Hash::make(Str::random(32)),
                'role' => 'engineer',
                'department' => 'AI Infrastructure',
                'job_title' => 'AI Engineer',
                'is_active' => true,
                'email_verified_at' => $verified['email_verified'] ? now() : null,
            ]);
        } else {
            if (!$user->is_active) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Your account is currently deactivated. Contact an administrator.',
                ], 403);
            }

            if (empty($user->firebase_uid)) {
                $user->firebase_uid = $verified['uid'];
            }
            if ($verified['email_verified'] && !$user->email_verified_at) {
                $user->email_verified_at = now();
            }
        }

        $user->last_login_at = now();
        $user->save();

        Auth::login($user, true);
        $request->session()->regenerate();

        ActivityLogger::log('auth.google_login', $user->name . ' signed in via Google Sign-In.', $user, [], $user);

        return response()->json([
            'ok' => true,
            'redirect' => route('dashboard'),
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        if ($user = Auth::user()) {
            ActivityLogger::log('auth.logout', $user->name . ' signed out of the Nexvearo console.', $user, [], $user);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'You have been signed out safely.');
    }
}
