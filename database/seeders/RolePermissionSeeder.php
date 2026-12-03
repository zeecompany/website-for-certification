<?php

namespace Database\Seeders;

use App\Models\RolePermission;
use App\Services\PermissionService;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Default granular permission matrix. Administrators can adjust the
     * matrix from the Super Admin panel (audited).
     */
    public function run(): void
    {
        $defaults = [
            User::ROLE_STUDENT => [
                'course.review.create' => true,
                'job.apply.create' => true,
            ],
            User::ROLE_INSTRUCTOR => [
                'course.create' => true,
                'course.manage.own' => true,
                'course.publish.own' => true,
                'job.apply.create' => true,
                'course.review.create' => true,
            ],
            User::ROLE_EMPLOYER => [
                'job.create' => true,
                'job.manage.own' => true,
                'application.review.own' => true,
                'company.manage.own' => true,
                'job.apply.create' => true,
            ],
            User::ROLE_ADMIN => [
                'course.moderate' => true,
                'job.moderate' => true,
                'application.view.any' => true,
                'certificate.revoke' => true,
                'payment.view.any' => true,
                'payment.refund' => true,
                'payment.record' => true,
                'user.manage' => true,
                'settings.manage' => true,
                'permissions.manage' => true,
                'audit.view' => true,
            ],
        ];

        foreach (PermissionService::catalogue() as $permission => $label) {
            foreach ($defaults as $role => $roleDefaults) {
                RolePermission::updateOrCreate(
                    ['role' => $role, 'permission' => $permission],
                    ['allowed' => $roleDefaults[$permission] ?? false],
                );
            }
        }

        \App\Services\PermissionService::flushCache();
    }
}