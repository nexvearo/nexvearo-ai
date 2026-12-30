<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingWebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_landing_pages_render_successfully(): void
    {
        $routes = [
            '/',
            '/platform',
            '/nvidia-showcase',
            '/pricing',
            '/about',
            '/contact',
            '/legal/privacy',
            '/legal/terms',
            '/console',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee('Nexvearo', false);
        }
    }

    public function test_home_page_contains_authoritative_company_and_nvidia_showcase_content(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('NVIDIA Run:ai', false);
        $response->assertSee('NVIDIA CUDA', false);
        $response->assertSee('NVIDIA NIM', false);
        $response->assertSee('NVIDIA Triton', false);
        $response->assertSee('NVIDIA Dynamo', false);
        $response->assertSee('Yathurshan Nirojan', false);
        $response->assertSee('Nexvearo Technologies (Private) Limited', false);
        $response->assertSee('Nexvearo Technologies, Inc.', false);
        $response->assertSee('+94 77 002 5343', false);
        $response->assertSee('+1 415-578-4931', false);
        $response->assertSee('16 Station Road, Colombo 04, Sri Lanka', false);
        $response->assertSee('353 Kearny Street, San Francisco, CA 94108, USA', false);
    }

    public function test_contact_inquiry_submission_persists_and_flashes_confirmation(): void
    {
        $response = $this->post('/contact', [
            'full_name' => 'Maya Fernando',
            'work_email' => 'maya@example.com',
            'company_name' => 'Colombo AI Labs',
            'role_title' => 'Cloud Administrator',
            'gpu_fleet_size' => '17–64 GPUs',
            'inquiry_type' => 'demo',
            'preferred_office' => 'sl',
            'message' => 'We would like a walkthrough of Nexvearo compute pool and allocation tracking.',
        ]);

        $response->assertRedirect(route('contact') . '#contact-form');
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('contact_inquiries', [
            'work_email' => 'maya@example.com',
            'company_name' => 'Colombo AI Labs',
            'preferred_office' => 'sl',
        ]);
    }

    public function test_contact_inquiry_validates_required_fields(): void
    {
        $response = $this->post('/contact', []);

        $response->assertSessionHasErrors([
            'full_name',
            'work_email',
            'company_name',
            'inquiry_type',
            'preferred_office',
            'message',
        ]);
    }
}
