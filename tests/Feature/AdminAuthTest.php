<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\EmailOtpNotification;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Laravel\Fortify\Features;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = User::create([
            'name' => 'Admin Yayasan',
            'email' => 'admin@himmatunayat.org',
            'password' => Hash::make('password123'),
        ]);

        $admin->forceFill([
            'role' => 'admin',
            'email_verified_at' => now(),
        ])->save();
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
        $response->assertSee('Yayasan Himmatun Ayat');
        $response->assertSee('Masuk ke Dashboard');
    }

    public function test_verified_admin_on_untrusted_device_is_challenged_with_email_otp(): void
    {
        Notification::fake();

        $admin = User::firstOrFail();

        $response = $this->post('/admin/login', [
            'email' => 'admin@himmatunayat.org',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.email-otp.show'));
        $this->assertGuest();
        $this->assertTrue(session('login.otp_required'));
        $this->assertSame($admin->id, session('login.id'));
        Notification::assertSentTo($admin, EmailOtpNotification::class);
    }

    public function test_unverified_admin_can_login_and_is_redirected_to_email_verification(): void
    {
        $unverifiedAdmin = User::create([
            'name' => 'Admin Belum Verifikasi',
            'email' => 'unverified@himmatunayat.org',
            'password' => Hash::make('password123'),
        ]);
        $unverifiedAdmin->forceFill(['role' => 'admin'])->save();

        $response = $this->post('/admin/login', [
            'email' => 'unverified@himmatunayat.org',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($unverifiedAdmin);

        $dashboardResponse = $this->get(route('admin.dashboard'));
        $dashboardResponse->assertRedirect(route('verification.notice'));
    }

    public function test_totp_routes_are_disabled(): void
    {
        $admin = User::firstOrFail();

        $this->actingAs($admin)->get('/admin/two-factor-setup')->assertStatus(404);
        $this->get('/admin/two-factor-challenge')->assertStatus(404);
    }

    public function test_typo_domain_backdoor_is_prevented_and_fails_safely(): void
    {
        // Vulnerability F-01 regression test: alternate typo domain MUST NOT authenticate
        $response = $this->post('/admin/login', [
            'email' => 'admin@himatunayyat.org',
            'password' => 'password123',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_demo_password_fallback_backdoor_is_prevented(): void
    {
        // Vulnerability F-01 regression test: password demo cannot bypass authentication
        $response = $this->post('/admin/login', [
            'email' => 'admin@himmatunayat.org',
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_admin_cannot_login_with_invalid_password(): void
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@himmatunayat.org',
            'password' => 'wrongpassword',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_admin_can_logout(): void
    {
        $user = User::first();

        $response = $this->actingAs($user)->post('/admin/logout');

        $this->assertGuest();
        $response->assertRedirect('/admin/login');
    }

    public function test_login_route_redirects_to_admin_login(): void
    {
        $response = $this->get('/login');

        $response->assertRedirect('/admin/login');
    }

    public function test_public_registration_is_disabled(): void
    {
        $this->assertFalse(Features::enabled(Features::registration()));

        $response = $this->get('/register');
        $response->assertStatus(404);

        $postResponse = $this->post('/register', [
            'name' => 'Attacker',
            'email' => 'attacker@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $postResponse->assertStatus(404);
    }

    public function test_login_throttling_rate_limiting(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', [
                'email' => 'admin@himmatunayat.org',
                'password' => 'wrong-pass',
            ]);
        }

        // 6th attempt must be throttled with HTTP 429 Too Many Requests
        $response = $this->post('/admin/login', [
            'email' => 'admin@himmatunayat.org',
            'password' => 'wrong-pass',
        ]);

        $response->assertStatus(429);
        $this->assertGuest();
    }

    public function test_password_reset_request_does_not_enumerate_users(): void
    {
        // Existing user
        $responseExisting = $this->post('/admin/forgot-password', [
            'email' => 'admin@himmatunayat.org',
        ]);
        $responseExisting->assertSessionHas('status');

        // Non-existent user
        $responseNonExistent = $this->post('/admin/forgot-password', [
            'email' => 'nonexistent@example.com',
        ]);
        // Generic response prevents account enumeration: both return the same status message
        $responseNonExistent->assertSessionHas('status');
        $responseNonExistent->assertSessionDoesntHaveErrors();
    }

    public function test_spoofed_x_forwarded_for_header_does_not_bypass_login_throttling(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->withHeader('X-Forwarded-For', "10.0.0.{$i}")
                ->post('/admin/login', [
                    'email' => 'admin@himmatunayat.org',
                    'password' => 'wrong-pass',
                ]);
        }

        $response = $this->withHeader('X-Forwarded-For', '10.0.0.99')
            ->post('/admin/login', [
                'email' => 'admin@himmatunayat.org',
                'password' => 'wrong-pass',
            ]);

        $response->assertStatus(429);
        $this->assertGuest();
    }

    public function test_spoofed_x_forwarded_host_does_not_poison_password_reset_link(): void
    {
        Notification::fake();

        $admin = User::firstOrFail();

        $this->withHeader('X-Forwarded-Host', 'evil.example')
            ->post('/admin/forgot-password', [
                'email' => $admin->email,
            ])
            ->assertSessionHas('status');

        Notification::assertSentTo($admin, ResetPassword::class, function (ResetPassword $notification) {
            $resetUrl = url(route('password.reset', ['token' => $notification->token, 'email' => 'admin@himmatunayat.org'], false));

            return ! str_contains($resetUrl, 'evil.example');
        });
    }

    public function test_security_headers_are_applied_to_web_responses(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->assertHeader('Content-Security-Policy', "frame-ancestors 'self'; object-src 'none'; base-uri 'self'");

        $httpsResponse = $this->get('https://localhost/admin/login');
        $httpsResponse->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    }
}
