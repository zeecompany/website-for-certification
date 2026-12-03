<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Courses (replaces legacy `course` table).
     *
     * Legacy mapping: subject -> title, description -> description,
     * level -> level, cost -> price (decimal), numOfHours ->
     * duration_minutes, lec_id -> instructor_id, coursePic -> thumbnail
     * (the legacy column was in $fillable but missing from the migration —
     * a fatal bug that is fixed here).
     *
     * Status workflow: draft -> pending_review -> published -> archived.
     * Instructors submit for review; administrators approve (publish) or
     * send back (reject -> draft).
     */
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instructor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('summary', 500)->nullable();
            $table->longText('description')->nullable();
            $table->string('category', 80)->default('general')->index();
            $table->string('level', 20)->default('beginner')->index(); // beginner|intermediate|advanced
            $table->string('language', 16)->default('en');
            $table->decimal('price', 10, 2)->default(0);
            $table->string('thumbnail')->nullable();
            $table->unsignedInteger('duration_minutes')->default(0);
            $table->text('requirements')->nullable();   // one per line
            $table->text('outcomes')->nullable();       // one per line
            $table->decimal('average_rating', 3, 2)->nullable();
            $table->unsignedInteger('enrolled_count')->default(0);
            $table->string('status', 20)->default('draft')->index(); // draft|pending_review|published|archived
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_note')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};