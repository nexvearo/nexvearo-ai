<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::withCount('workloadRequests')->orderBy('role')->orderBy('name')->get();

        return view('dashboard.users.index', [
            'users' => $users,
            'stats' => [
                'total' => $users->count(),
                'admins' => $users->where('role', 'admin')->count(),
                'managers' => $users->where('role', 'manager')->count(),
                'engineers' => $users->where('role', 'engineer')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('dashboard.users.form', [
            'managedUser' => new User(['role' => 'engineer', 'is_active' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'manager', 'engineer'])],
            'department' => ['nullable', 'string', 'max:100'],
            'job_title' => ['nullable', 'string', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = $request->boolean('is_active', true);

        $user = User::create($validated);

        ActivityLogger::log('user.created', "Created user account {$user->email} ({$user->roleLabel()}).", $user);

        return redirect()->route('dashboard.users.index')->with('status', "User {$user->name} created successfully.");
    }

    public function edit(User $user): View
    {
        return view('dashboard.users.form', [
            'managedUser' => $user,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'manager', 'engineer'])],
            'department' => ['nullable', 'string', 'max:100'],
            'job_title' => ['nullable', 'string', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $isActive = $request->boolean('is_active', false);

        if ($user->isAdmin() && (!$isActive || $validated['role'] !== 'admin')) {
            $otherAdmins = User::where('role', 'admin')->where('is_active', true)->where('id', '!=', $user->id)->count();
            if ($otherAdmins === 0) {
                return back()->with('error', 'Cannot deactivate or demote the last active Administrator.');
            }
        }

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_active'] = $isActive;
        $user->update($validated);

        ActivityLogger::log('user.updated', "Updated user account {$user->email} ({$user->roleLabel()}).", $user);

        return redirect()->route('dashboard.users.index')->with('status', "User {$user->name} updated.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ($user->isAdmin() && User::where('role', 'admin')->where('id', '!=', $user->id)->count() === 0) {
            return back()->with('error', 'Cannot delete the last Administrator account.');
        }

        $email = $user->email;
        $user->delete();

        ActivityLogger::log('user.deleted', "Deleted user account {$email}.");

        return redirect()->route('dashboard.users.index')->with('status', "User {$email} deleted.");
    }
}
