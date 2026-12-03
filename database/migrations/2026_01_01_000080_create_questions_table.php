<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exam questions (replaces legacy `question` table; legacy stored the
     * correct answer as `correct_ans` -> question_option.id, an inverted
     * reference that broke when options were edited. Correctness now lives
     * on the option rows via `is_correct`).
     */
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
            $table->text('question_text');
            $table->string('type', 20)->default('multiple_choice'); // extensible: true_false, ...
            $table->unsignedInteger('points')->default(1);
            $table->unsignedInteger('position')->default(0);
            $table->text('explanation')->nullable();
            $table->timestamps();
            $table->index(['exam_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};