<?php

namespace App\Http\Controllers;

use App\Services\StripeCheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StripeCheckoutController extends Controller
{
    public function checkout(Request $request, StripeCheckoutService $stripe): RedirectResponse
    {
        $validated = $request->validate([
            'plan' => ['required', Rule::in(['starter', 'growth'])],
            'billing' => ['required', Rule::in(['monthly', 'annual'])],
        ]);

        $plan = collect(config('nexvearo.pricing', []))
            ->firstWhere('slug', $validated['plan']);

        if (!$plan || empty($plan['monthly'])) {
            return redirect()->route('pricing')->with('error', 'Selected plan is unavailable for online checkout.');
        }

        try {
            $successUrl = route('pricing.checkout.success') . '?session_id={CHECKOUT_SESSION_ID}';
            $cancelUrl = route('pricing.checkout.cancel');

            $session = $stripe->createSubscriptionSession($plan, $validated['billing'], $successUrl, $cancelUrl);

            return redirect()->away($session['url']);
        } catch (\Throwable $e) {
            return redirect()->route('pricing')->with('error', $e->getMessage());
        }
    }

    public function success(Request $request, StripeCheckoutService $stripe): View
    {
        $sessionId = (string) $request->query('session_id', '');
        $session = $sessionId !== '' ? $stripe->retrieveSession($sessionId) : null;

        return view('landing.checkout-success', [
            'session' => $session,
            'planName' => $session['metadata']['plan_name'] ?? 'Nexvearo Subscription',
            'billing' => ucfirst($session['metadata']['billing'] ?? 'monthly'),
            'customerEmail' => $session['customer_details']['email'] ?? $session['customer_email'] ?? null,
        ]);
    }

    public function cancel(): RedirectResponse
    {
        return redirect()->route('pricing')->with('status', 'Checkout was cancelled. You can select a plan whenever you are ready.');
    }
}
