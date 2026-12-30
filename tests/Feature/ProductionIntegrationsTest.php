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
}
