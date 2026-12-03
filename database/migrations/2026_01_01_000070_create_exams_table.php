<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exams (replaces legacy `exam` table; legacy stored duration as a
     * MySQL TIME column — now minutes, plus pass mark and attempt limit
     * which the certification workflow requires).
     */
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedInteger('duration_minutes')->default(30);
            $table->unsignedTinyInteger('pass_percent')->default(70);
            $table->unsignedTinyInteger('max_attempts')->default(3);
            $table->string('status', 20)->default('draft')->index(); // draft|published|archived
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};