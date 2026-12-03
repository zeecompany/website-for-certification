<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use App\Services\PermissionService;
use App\Support\Notifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private readonly PermissionService $permissions,
        private readonly AuditService $audit,
    ) {
    }

    /** User directory: search + role/status filters + pagination. */
    public function index(Request $request): View
    {
        abort_unless($this->permissions->canUser($request->user(), 'user.manage'), 403);

        $query = User::query()->with('organization')->latest();

        if ($request->filled('q')) {
            $like = '%'.$request->query('q').'%';
            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('username', 'like', $like);
            });
        }

        if ($request->filled('role') && in_array($request->query('role'), User::ROLES, true)) {
            $query->where('role', $request->query('role'));
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->query('status') === 'active');
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(Request $request, User $user): View
    {
        abort_unless($this->permissions->canUser($request->user(), 'user.manage'), 403);

        $user->load([
            'organization',
            'coursesTaught' => fn ($q) => $q->withCount('enrollments'),
            'certificates.course',
            'payments' => fn ($q) => $q->latest()->limit(5),
        ]);

        $auditLogs = $user->auditLogs()->with('user')->latest()->limit(10)->get();

        return view('admin.users.show', compact('user', 'auditLogs'));
    }

    /** Change a user's role. Never allows changing your own role. */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        abort_unless($this->permissions->canUser($request->user(), 'user.manage'), 403);

        $data = $request->validate([
            'role' => ['required', Rule::in(User::ROLES)],
        ]);

        abort_if($user->id === $request->user()->id, 403, 'You cannot change your own role.');

        $old = $user->role;

        $user->update(['role' => $data['role']]);

        $this->audit->log(
            'user.role_changed',
            "Role of {$user->email} changed {$old} → {$data['role']} by administrator.",
            $user,
            ['role' => $old],
            ['role' => $data['role']],
        );

        Notifier::push(
            $user,
            'role-changed',
            'Account role updated',
            "An administrator changed your account role to “{$data['role']}”.",
            route($user->homeRoute()),
        );

        return back()->with('success', 'Role updated.');
    }

    /** Activate / deactivate an account. Never allows deactivating yourself. */
    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        abort_unless($this->permissions->canUser($request->user(), 'user.manage'), 403);

        abort_if($user->id === $request->user()->id, 403, 'You cannot deactivate your own account.');

        $user->update(['is_active' => ! $user->is_active]);

        $this->audit->log(
            $user->is_active ? 'user.activated' : 'user.deactivated',
            "Account {$user->email} ".($user->is_active ? 'activated' : 'deactivated').' by administrator.',
            $user,
            [],
            ['is_active' => $user->is_active],
        );

        return back()->with('success', $user->is_active ? 'Account activated.' : 'Account deactivated.');
    }
}