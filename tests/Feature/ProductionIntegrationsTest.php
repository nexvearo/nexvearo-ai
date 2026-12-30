<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryConfirmation;
use App\Mail\ContactInquiryNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ProductionIntegrationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_smtp_configuration_reads_exact_password_and_host(): void
    {
        $envContent = file_get_contents(base_path('.env'));
        $this->assertStringContainsString('MAIL_HOST=mail.nexvearo.com', $envContent);
        $this->assertStringContainsString('MAIL_USERNAME=hello@nexvearo.com', $envContent);
        $this->assertStringContainsString("MAIL_PASSWORD='E;l6DIRSjZz{VVE.'", $envContent);
        $this->assertStringContainsString('TURNSTILE_SITE_KEY=0x4AAAAAAHJFzxBFBuhggA9u', $envContent);
        $this->assertStringContainsString('TURNSTILE_SECRET_KEY=0x4AAAAAAHJFz7mafYHCajvNyZN5Ay_y2dI', $envContent);
    }

    public function test_contact_form_sends_notification_and_confirmation_emails(): void
    {
        Mail::fake();

        config(['mail.from.address' => 'hello@nexvearo.com']);

        $response = $this->post('/contact', [
            'full_name' => 'Alex Rivera',
            'work_email' => 'alex@example.com',
            'company_name' => 'Vector Ops',
            'role_title' => 'AI Lead',
            'gpu_fleet_size' => '17–64 GPUs',
            'inquiry_type' => 'demo',
            'preferred_office' => 'usa',
            'message' => 'Requesting a complete platform walkthrough for our cluster.',
        ]);

        $response->assertRedirect(route('contact') . '#contact-form');
        Mail::assertSent(ContactInquiryNotification::class, function ($mail) {
            return $mail->hasTo('hello@nexvearo.com');
        });
        Mail::assertSent(ContactInquiryConfirmation::class, function ($mail) {
            return $mail->hasTo('alex@example.com');
        });
    }

    public function test_turnstile_blocks_and_allows_contact_and_login_forms(): void
    {
        Mail::fake();

        config([
            'services.turnstile.enabled' => true,
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret-key',
        ]);

        $user = User::create([
            'name' => 'Turnstile User',
            'email' => 'ts@nexvearo.test',
            'password' => Hash::make('Secret@123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // 1. Missing token fails closed
        $this->post('/contact', [
            'full_name' => 'Bot Test',
            'work_email' => 'bot@example.com',
            'company_name' => 'Bot Corp',
            'inquiry_type' => 'demo',
            'preferred_office' => 'global',
            'message' => 'Should be rejected due to missing Turnstile token.',
        ])->assertSessionHasErrors('cf-turnstile-response');

        $this->post('/login', [
            'email' => 'ts@nexvearo.test',
            'password' => 'Secret@123',
        ])->assertSessionHasErrors('cf-turnstile-response');

        // 2. Cloudflare returns false first, then true twice
        Http::fake([
            'challenges.cloudflare.com/*' => Http::sequence()
                ->push(['success' => false], 200)
                ->push(['success' => true], 200)
                ->push(['success' => true], 200),
        ]);

        $this->post('/login', [
            'email' => 'ts@nexvearo.test',
            'password' => 'Secret@123',
            'cf-turnstile-response' => 'bad-token',
        ])->assertSessionHasErrors('cf-turnstile-response');

        // 3. Cloudflare returns true
        $this->post('/login', [
            'email' => 'ts@nexvearo.test',
            'password' => 'Secret@123',
            'cf-turnstile-response' => 'valid-token',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post('/contact', [
            'full_name' => 'Real User',
            'work_email' => 'real@example.com',
            'company_name' => 'Real AI',
            'inquiry_type' => 'demo',
            'preferred_office' => 'sl',
            'message' => 'Legitimate inquiry with verified Turnstile token.',
            'cf-turnstile-response' => 'valid-token',
        ])->assertRedirect(route('contact') . '#contact-form');
    }

    public function test_deploy_hook_enforces_token_and_allowlist(): void
    {
        config(['services.deploy.token' => 'test-deploy-token-secret']);

        // Missing token -> 403
        $this->postJson('/_deploy', ['action' => 'clear_cache'])->assertStatus(403);

        // Wrong token -> 403
        $this->withHeader('X-Deploy-Token', 'wrong-token')
            ->postJson('/_deploy', ['action' => 'clear_cache'])
            ->assertStatus(403);

        // Disallowed seeder -> 422
        $this->withHeader('X-Deploy-Token', 'test-deploy-token-secret')
            ->postJson('/_deploy', ['action' => 'seed', 'seeder' => 'EvilSeeder'])
            ->assertStatus(422);

        // Valid clear_cache
        $this->withHeader('X-Deploy-Token', 'test-deploy-token-secret')
            ->postJson('/_deploy', ['action' => 'clear_cache'])
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'action' => 'clear_cache']);

        // Valid idempotent UpdateSeeder
        $this->withHeader('X-Deploy-Token', 'test-deploy-token-secret')
            ->postJson('/_deploy', ['action' => 'seed', 'seeder' => 'UpdateSeeder'])
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'action' => 'seed']);
    }

    public function test_firebase_google_sign_in_verifies_and_creates_user(): void
    {
        Http::fake([
            'identitytoolkit.googleapis.com/*' => Http::sequence()
                ->push(['error' => ['message' => 'INVALID_ID_TOKEN']], 400)
                ->push([
                    'users' => [
                        [
                            'localId' => 'firebase-uid-999',
                            'email' => 'googleuser@nexvearo.test',
                            'displayName' => 'Google Engineer',
                            'emailVerified' => true,
                        ],
                    ],
                ], 200),
        ]);

        // Invalid token -> 422
        $this->postJson('/auth/firebase/google', ['id_token' => 'bad-token'])
            ->assertStatus(422)
            ->assertJson(['ok' => false]);

        // Valid token -> creates engineer user & authenticates
        $this->postJson('/auth/firebase/google', ['id_token' => 'good-token'])
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'redirect' => route('dashboard')]);

        $this->assertDatabaseHas('users', [
            'email' => 'googleuser@nexvearo.test',
            'firebase_uid' => 'firebase-uid-999',
            'role' => 'engineer',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'auth.google_login',
        ]);
    }

    public function test_stripe_checkout_redirects_to_hosted_page_without_sandbox_labels(): void
    {
        // Pricing page must not mention sandbox or altitude1
        $pricingHtml = $this->get('/pricing')->assertStatus(200)->getContent();
        $this->assertStringNotContainsStringIgnoringCase('sandbox', $pricingHtml);
        $this->assertStringNotContainsStringIgnoringCase('altitude1', $pricingHtml);

        Http::fake([
            'api.stripe.com/v1/checkout/sessions' => Http::response([
                'id' => 'cs_live_mock_123',
                'url' => 'https://checkout.stripe.com/c/pay/cs_live_mock_123',
            ], 200),
            'api.stripe.com/v1/checkout/sessions/cs_live_mock_123' => Http::response([
                'id' => 'cs_live_mock_123',
                'customer_details' => ['email' => 'buyer@company.com'],
                'metadata' => ['plan_name' => 'Growth Pools', 'billing' => 'annual'],
            ], 200),
        ]);

        $this->post('/pricing/checkout', [
            'plan' => 'growth',
            'billing' => 'annual',
        ])->assertRedirect('https://checkout.stripe.com/c/pay/cs_live_mock_123');

        $this->get('/pricing/checkout/success?session_id=cs_live_mock_123')
            ->assertStatus(200)
            ->assertSee('Growth Pools', false)
            ->assertSee('buyer@company.com', false);

        $this->get('/pricing/checkout/cancel')
            ->assertRedirect(route('pricing'))
            ->assertSessionHas('status');
    }

    public function test_tawk_chat_and_no_altitude1_mentions_across_public_and_auth_pages(): void
    {
        $home = $this->get('/')->assertStatus(200);
        $home->assertSee('embed.tawk.to/6b34c1b7f598574383c84f63/1kb319e8d', false);

        $this->assertStringNotContainsStringIgnoringCase('altitude1', $home->getContent());

        $loginHtml = $this->get('/login')->assertStatus(200)->getContent();
        $loginVisible = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $loginHtml);
        $this->assertStringNotContainsStringIgnoringCase('altitude1', $loginVisible);
        $this->assertStringContainsString('Continue with Google', $loginHtml);

        $admin = User::create([
            'name' => 'Admin Check',
            'email' => 'check@nexvearo.test',
            'password' => Hash::make('Secret@123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $dashHtml = $this->actingAs($admin)->get('/dashboard')->assertStatus(200)->getContent();
        $this->assertStringNotContainsStringIgnoringCase('altitude1', $dashHtml);
    }

    public function test_nex_x1_demo_landing_page_and_chat_endpoint_work(): void
    {
        $page = $this->get('/nex-x1')->assertStatus(200);
        $page->assertSee('Nex X.1', false);
        $page->assertSee('NVIDIA NIM', false);
        $page->assertSee('NVIDIA NeMo', false);
        $page->assertSee('NVIDIA Triton', false);
        $page->assertSee('NVIDIA CUDA', false);
        $page->assertSee('NVIDIA Riva', false);
        $this->assertStringNotContainsStringIgnoringCase('altitude1', $page->getContent());

        // Interactive demo mode (no NIM API key)
        config(['services.nvidia_nim.api_key' => null]);

        $this->postJson('/nex-x1/chat', [
            'message' => 'Size GPUs for Llama-3 70B FP8 inference',
        ])
            ->assertStatus(200)
            ->assertJson(['ok' => true])
            ->assertJsonPath('meta.mode', 'interactive_demo')
            ->assertJsonPath('meta.guardrail_status', 'Passed')
            ->assertJsonStructure(['ok', 'reply', 'meta' => ['sdks_used', 'guardrail_status', 'latency_ms']]);

        // Live NVIDIA NIM API mode (mocked)
        config(['services.nvidia_nim.api_key' => 'nvapi-test-key']);
        Http::fake([
            'integrate.api.nvidia.com/*' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'Use 2x H100 SXM5 GPUs with TensorRT-LLM FP8.']],
                ],
            ], 200),
        ]);

        $this->postJson('/nex-x1/chat', [
            'message' => 'Recommend GPUs for 70B inference',
        ])
            ->assertStatus(200)
            ->assertJsonPath('meta.mode', 'nvidia_nim')
            ->assertJsonPath('reply', 'Use 2x H100 SXM5 GPUs with TensorRT-LLM FP8.');
    }
}
