<?php

namespace App\Services;

use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class PermissionService
{
    /**
     * Canonical permission catalogue. The Super Admin "Roles &
     * Permissions" page renders exactly this list per role. `admin`
     * implicitly holds every permission.
     *
     * @return array<string, array<int, string>> role => permissions
     */
    public static function catalogue(): array
    {
        return [
            'course.create' => 'Create courses (instructor)',
            'course.manage.own' => 'Edit own courses, lessons & exams (instructor)',
            'course.publish.own' => 'Submit own courses for review (instructor)',
            'course.moderate' => 'Approve / reject / archive any course (admin)',
            'job.create' => 'Create job postings (employer)',
            'job.manage.own' => 'Edit own job postings (employer)',
            'application.review.own' => 'Review applicants for own jobs (employer)',
            'company.manage.own' => 'Edit own company profile (employer)',
            'job.moderate' => 'Approve / reject / close any job posting (admin)',
            'application.view.any' => 'View applications across the platform (admin)',
            'course.review.create' => 'Write course reviews (enrolled students)',
            'job.apply.create' => 'Apply to jobs (all signed-in learners)',
            'certificate.revoke' => 'Revoke / restore certificates (admin)',
            'payment.view.any' => 'View all payments (admin)',
            'payment.refund' => 'Refund payments (admin)',
            'payment.record' => 'Record manual payments (admin)',
            'user.manage' => 'Manage users: roles, activation (admin)',
            'settings.manage' => 'Edit platform settings (admin)',
            'permissions.manage' => 'Edit the role-permission matrix (admin)',
            'audit.view' => 'View audit logs (admin)',
        ];
    }

    /**
     * Whether a role may perform a permission. Admins always may.
     * Results are cached for 5 minutes and flushed when the matrix
     * changes.
     */
    public function can(string $role, string $permission): bool
    {
        if ($role === User::ROLE_ADMIN) {
            return true;
        }

        $matrix = Cache::remember('wazifiq.permissions', now()->addMinutes(5), function () {
            return RolePermission::query()
                ->get()
                ->mapWithKeys(fn (RolePermission $rp) => [$rp->role.'.'.$rp->permission => $rp->allowed])
                ->all();
        });

        return (bool) ($matrix[$role.'.'.$permission] ?? false);
    }

    public function canUser(?User $user, string $permission): bool
    {
        if ($user === null) {
            return false;
        }

        return $this->can($user->role, $permission);
    }

    public static function flushCache(): void
    {
        Cache::forget('wazifiq.permissions');
    }
}