<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\RolePermission;
use App\Models\User;
use App\Models\WebhookEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email atau password admin salah.',
            ])->onlyInput('email');
        }

        if (! Auth::user()->isAdmin()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Akun ini bukan Admin. Gunakan halaman login user biasa.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function dashboard(): View
    {
        $users = User::query()->latest()->get(['id', 'name', 'email', 'role', 'status', 'created_at']);
        $activeUsers = $users->filter(fn (User $u) => ($u->status ?? 'active') === 'active')->values();
        $pendingUsers = $users->filter(fn (User $u) => ($u->status ?? 'active') === 'pending')->values();
        $userPermissions = RolePermission::firstOrCreate(['role' => 'user']);

        return view('admin.dashboard', [
            'users' => $activeUsers,
            'pendingUsers' => $pendingUsers,
            'adminCount' => $activeUsers->where('role', 'admin')->count(),
            'userCount' => $activeUsers->where('role', 'user')->count(),
            'projectCount' => Project::count(),
            'eventCount' => WebhookEvent::count(),
            'userPermissions' => $userPermissions,
        ]);
    }

    public function storeUser(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:admin,user'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status' => 'active',
        ]);

        return response()->json(['ok' => true, 'user' => $user], 201);
    }

    public function approveUser(User $user): JsonResponse
    {
        $user->update(['status' => 'active']);

        return response()->json(['ok' => true]);
    }

    public function rejectUser(Request $request, User $user): JsonResponse
    {
        if ($user->isPrimaryAdmin() || $user->id === $request->user()->id) {
            return response()->json(['message' => 'Akun ini tidak dapat ditolak atau dihapus.'], 422);
        }

        $user->delete();

        return response()->json(['ok' => true]);
    }

    public function updatePermissions(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'can_create_project' => ['sometimes', 'boolean'],
            'can_replay' => ['sometimes', 'boolean'],
            'can_stress_test' => ['sometimes', 'boolean'],
            'can_delete_events' => ['sometimes', 'boolean'],
            'can_use_live_shooter' => ['sometimes', 'boolean'],
        ]);

        $perm = RolePermission::firstOrCreate(['role' => 'user']);
        $perm->update($validated);

        return response()->json(['ok' => true, 'permissions' => $perm->fresh()]);
    }

    public function toggleUserRole(Request $request, User $user): JsonResponse
    {
        if ($user->isPrimaryAdmin()) {
            return response()->json(['message' => 'Admin Utama dilindungi dan rolenya tidak dapat diubah siapa pun.'], 422);
        }

        if ($user->id === $request->user()->id) {
            return response()->json(['message' => 'Tidak bisa mengubah role akun sendiri.'], 422);
        }

        $user->update(['role' => $user->role === 'admin' ? 'user' : 'admin']);

        return response()->json(['ok' => true, 'role' => $user->role]);
    }

    public function destroyUser(Request $request, User $user): JsonResponse
    {
        if ($user->isPrimaryAdmin()) {
            return response()->json(['message' => 'Admin Utama dilindungi dan tidak bisa dihapus oleh siapa pun!'], 422);
        }

        if ($user->id === $request->user()->id) {
            return response()->json(['message' => 'Tidak bisa menghapus akun sendiri.'], 422);
        }

        $user->delete();

        return response()->json(['ok' => true]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
