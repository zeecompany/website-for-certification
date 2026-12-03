<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Payments for course enrollments (and, later, subscription plans).
     *
     * Security note: `amount` and `currency` are ALWAYS written
     * server-side from the course price / plan definition — never taken
     * from the client request (the legacy StripePaymentController trusted
     * a client-supplied `courseAmount`, a price-tampering vulnerability).
     *
     * A payment only becomes `paid` via a verified Stripe webhook event or
     * an explicit administrator action (audited). Enrollment access is
     * granted on paid status (or immediately for free courses).
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            $table->string('payer_name');
            $table->string('payer_email');
            $table->decimal('amount', 10, 2);
            $table->string('currency', 8)->default('USD');
            $table->string('method', 20)->default('manual'); // stripe|manual
            $table->string('status', 20)->default('pending')->index(); // pending|paid|failed|refunded
            $table->string('transaction_id')->nullable()->index();
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};