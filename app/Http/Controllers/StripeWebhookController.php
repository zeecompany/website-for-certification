<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class StripeWebhookController extends Controller
{
    /**
     * Stripe webhook endpoint (excluded from CSRF in routes/web.php).
     *
     * The payload signature is verified with the webhook secret; unsigned
     * or forged requests are rejected with 400. Processing is idempotent.
     */
    public function __invoke(Request $request, PaymentService $payments): Response
    {
        $secret = config('services.stripe.webhook_secret');

        if (blank($secret)) {
            Log::warning('Wazifiq: Stripe webhook called but STRIPE_WEBHOOK_SECRET is not configured.');

            return response('Webhook not configured', 400);
        }

        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature', '');

        try {
            $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (\UnexpectedValueException $e) {
            return response('Invalid payload', 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            return response('Invalid signature', 400);
        }

        try {
            $payments->handleStripeEvent($event);
        } catch (\Throwable $e) {
            Log::error('Wazifiq: webhook processing failed.', ['error' => $e->getMessage()]);

            return response('Processing failed', 500);
        }

        return response('OK', 200);
    }
}