<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Granular role-permission matrix. Roles: admin, instructor, employer,
     * student. Permissions are checked by App\Services\PermissionService
     * (e.g. "course.publish", "job.approve", "payment.refund",
     * "certificate.revoke", "user.manage", "settings.manage").
     *
     * The `admin` role implicitly holds every permission; the matrix
     * controls the other roles and is editable by administrators from
     * the Super Admin panel (with audit logging).
     */
    public function up(): void
    {
        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('role', 20)->index();
            $table->string('permission', 100);
            $table->boolean('allowed')->default(false);
            $table->timestamps();
            $table->unique(['role', 'permission']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
    }
};