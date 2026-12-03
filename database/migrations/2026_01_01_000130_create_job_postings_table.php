<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Job postings (table named `job_postings` because the Laravel queue
     * system already owns a `jobs` table). Every posting belongs to an
     * organisation — the basis of employer data isolation.
     *
     * Status workflow: draft -> pending (admin approval) -> open ->
     * closed -> archived. Rejected postings return to draft with a note.
     */
    public function up(): void
    {
        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('posted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('description');
            $table->longText('requirements')->nullable();
            $table->string('location');
            $table->string('workplace', 20)->default('onsite')->index(); // onsite|remote|hybrid
            $table->string('employment_type', 20)->default('full_time')->index(); // full_time|part_time|contract|internship
            $table->string('experience_level', 20)->default('entry')->index(); // entry|mid|senior|lead
            $table->decimal('salary_min', 10, 2)->nullable();
            $table->decimal('salary_max', 10, 2)->nullable();
            $table->string('currency', 8)->default('USD');
            $table->unsignedInteger('vacancies')->default(1);
            $table->string('status', 20)->default('pending')->index(); // draft|pending|open|closed|archived
            $table->text('review_note')->nullable();
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamp('posted_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_postings');
    }
};