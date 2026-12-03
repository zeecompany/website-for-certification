<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RolePermission;
use App\Models\User;
use App\Services\AuditService;
use App\Services\PermissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminRoleController extends Controller
{
    public function __construct(private readonly AuditService $audit)
    {
    }

    /**
     * Granular role-permission matrix. Admins implicitly hold every
     * permission (that column is rendered read-only). Changes are
     * audited and the permission cache flushed immediately.
     *
     * The form posts checkboxes named `permissions[{role}|{permission}]`.
     */
    public function index(Request $request): View
    {
        abort_unless($request->user()?->isAdmin() ?? false, 403);

        $catalogue = PermissionService::catalogue();
        $roles = [User::ROLE_STUDENT, User::ROLE_INSTRUCTOR, User::ROLE_EMPLOYER];

        $matrix = RolePermission::query()->get()
            ->mapWithKeys(fn (RolePermission $rp) => [$rp->role.'|'.$rp->permission => (bool) $rp->allowed]);

        return view('admin.roles.index', compact('catalogue', 'roles', 'matrix'));
    }

    public function update(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin() ?? false, 403);

        $request->validate(['permissions' => ['present']]);

        $catalogue = array_keys(PermissionService::catalogue());
        $roles = [User::ROLE_STUDENT, User::ROLE_INSTRUCTOR, User::ROLE_EMPLOYER];

        $changes = [];

        foreach ($roles as $role) {
            foreach ($catalogue as $permission) {
                $new = $request->boolean($role.'|'.$permission);

                $rp = RolePermission::firstOrNew(['role' => $role, 'permission' => $permission]);
                $old = (bool) $rp->allowed;

                if ($old !== $new) {
                    $rp->allowed = $new;
                    $rp->save();

                    $changes[] = "{$role}: {$permission} ".($new ? 'granted' : 'revoked');
                }
            }
        }

        PermissionService::flushCache();

        if ($changes !== []) {
            $this->audit->log(
                'permission.changed',
                'Role permission matrix updated: '.implode('; ', $changes).'.',
                null,
                [],
                ['changes' => $changes],
            );
        }

        $count = count($changes);
        $message = $count === 0
            ? 'No changes were made.'
            : 'Permissions saved ('.$count.' change'.($count === 1 ? '' : 's').').';

        return back()->with('success', $message);
    }
}