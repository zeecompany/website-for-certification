<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Lessons (replaces legacy `videos`, `pdf` and `description` tables,
     * which modelled course content as three disconnected tables).
     * A lesson can carry a video (URL embed or uploaded file), a PDF
     * resource and/or text content.
     */
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->longText('content')->nullable();
            $table->string('video_url', 2048)->nullable();
            $table->string('video_file')->nullable();
            $table->string('pdf_file')->nullable();
            $table->unsignedInteger('duration_minutes')->default(0);
            $table->unsignedInteger('position')->default(0)->index();
            $table->boolean('is_preview')->default(false);
            $table->timestamps();
            $table->unique(['course_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};