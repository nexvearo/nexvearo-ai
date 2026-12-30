<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class StripeCheckoutService
{
    public function isConfigured(): bool
    {
        return filled(config('services.stripe.secret'));
    }

    /**
     * Create a hosted Stripe Checkout Subscription Session using Stripe's REST API.
     *
     * @return array{id: string, url: string}
     */
    public function createSubscriptionSession(
        array $plan,
        string $billing,
        string $successUrl,
        string $cancelUrl
    ): array {
        $secret = (string) config('services.stripe.secret');
        if ($secret === '') {
            throw new \RuntimeException('Payment gateway is not configured.');
        }

        $isAnnual = $billing === 'annual';
        $monthlyPrice = (int) $plan['monthly'];
        $annualMonthlyPrice = (int) $plan['annual'];
        $unitAmountCents = $isAnnual
            ? $annualMonthlyPrice * 12 * 100
            : $monthlyPrice * 100;

        $interval = $isAnnual ? 'year' : 'month';
        $currency = strtolower((string) config('services.stripe.currency', 'usd'));

        $payload = [
            'mode' => 'subscription',
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => $currency,
                        'unit_amount' => $unitAmountCents,
                        'recurring' => [
                            'interval' => $interval,
                        ],
                        'product_data' => [
                            'name' => 'Nexvearo ' . $plan['name'] . ($isAnnual ? ' (Annual)' : ' (Monthly)'),
                            'description' => $plan['description'],
                        ],
                    ],
                    'quantity' => 1,
                ],
            ],
            'metadata' => [
                'plan_slug' => $plan['slug'],
                'plan_name' => $plan['name'],
                'billing' => $billing,
            ],
        ];

        $response = Http::asForm()
            ->withToken($secret)
            ->timeout(15)
            ->post('https://api.stripe.com/v1/checkout/sessions', $payload);

        if (!$response->successful() || blank($response->json('url'))) {
            Log::error('Stripe Checkout session creation failed.', [
                'status' => $response->status(),
                'body' => $response->json('error.message') ?? $response->body(),
            ]);

            throw new \RuntimeException('Unable to initiate checkout right now. Please try again or contact our team.');
        }

        return [
            'id' => (string) $response->json('id'),
            'url' => (string) $response->json('url'),
        ];
    }

    public function retrieveSession(string $sessionId): ?array
    {
        $secret = (string) config('services.stripe.secret');
        if ($secret === '' || blank($sessionId)) {
            return null;
        }

        try {
            $response = Http::withToken($secret)
                ->timeout(10)
                ->get("https://api.stripe.com/v1/checkout/sessions/{$sessionId}");

            return $response->successful() ? $response->json() : null;
        } catch (\Throwable $e) {
            Log::warning('Stripe session lookup failed: ' . $e->getMessage());

            return null;
        }
    }
}
