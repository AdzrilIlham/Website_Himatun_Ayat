<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\AdminInvitationNotification;
use App\Notifications\EmailOtpNotification;
use App\Services\EmailOtpService;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthEmailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_invitation_email_uses_custom_yayasan_branding(): void
    {
        Notification::fake();

        $inviter = User::factory()->withTwoFactor()->create([
            'name' => 'Ahmad Pengurus',
        ]);

        $response = $this->actingAs($inviter)->post(route('admin.users.store'), [
            'name' => 'Siti Aminah',
            'email' => 'siti@himmatunayat.org',
        ]);

        $response->assertRedirect(route('admin.users.index'));

        $invitee = User::where('email', 'siti@himmatunayat.org')->firstOrFail();

        Notification::assertSentTo($invitee, AdminInvitationNotification::class, function (AdminInvitationNotification $notification) use ($invitee): bool {
            $mailMessage = $notification->toMail($invitee);

            $this->assertInstanceOf(MailMessage::class, $mailMessage);
            $this->assertNull($mailMessage->markdown);
            $this->assertSame('Undangan Administrator — Yayasan Himmatun Ayat Bandung', $mailMessage->subject);
            $this->assertIsArray($mailMessage->view);
            $this->assertSame('emails.auth.admin-invitation', $mailMessage->view['html']);
            $this->assertSame('emails.auth.admin-invitation-text', $mailMessage->view['text']);

            $html = view($mailMessage->view['html'], $mailMessage->viewData)->render();
            $text = view($mailMessage->view['text'], $mailMessage->viewData)->render();

            $this->assertBrandElementsPresent($html, $text);
            $this->assertStringContainsString('Undangan Administrator', $html);
            $this->assertStringContainsString('Siti Aminah', $html);
            $this->assertStringContainsString('Ahmad Pengurus', $html);
            $this->assertStringContainsString('siti@himmatunayat.org', $html);
            $this->assertStringContainsString('Setel Password &amp; Aktifkan Akun', $html);
            $this->assertStringContainsString(e((string) $mailMessage->viewData['actionUrl']), $html);
            $this->assertStringContainsString((string) $mailMessage->viewData['actionUrl'], $text);
            $this->assertNoDefaultEnglishLaravelCopy($html, $text);

            return true;
        });
    }

    public function test_password_reset_email_uses_custom_yayasan_branding(): void
    {
        Notification::fake();

        $admin = User::factory()->withTwoFactor()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@himmatunayat.org',
        ]);

        $this->post('/admin/forgot-password', [
            'email' => $admin->email,
        ])->assertSessionHas('status');

        Notification::assertSentTo($admin, ResetPassword::class, function (ResetPassword $notification) use ($admin): bool {
            $mailMessage = $notification->toMail($admin);

            $this->assertInstanceOf(MailMessage::class, $mailMessage);
            $this->assertNull($mailMessage->markdown);
            $this->assertSame('Atur Ulang Password — Yayasan Himmatun Ayat Bandung', $mailMessage->subject);
            $this->assertIsArray($mailMessage->view);
            $this->assertSame('emails.auth.reset-password', $mailMessage->view['html']);
            $this->assertSame('emails.auth.reset-password-text', $mailMessage->view['text']);

            $html = view($mailMessage->view['html'], $mailMessage->viewData)->render();
            $text = view($mailMessage->view['text'], $mailMessage->viewData)->render();

            $this->assertBrandElementsPresent($html, $text);
            $this->assertStringContainsString('Budi Santoso', $html);
            $this->assertStringContainsString('budi@himmatunayat.org', $html);
            $this->assertStringContainsString('Atur Ulang Password', $html);
            $this->assertStringContainsString('60 menit', $html);
            $this->assertStringContainsString(e((string) $mailMessage->viewData['actionUrl']), $html);
            $this->assertStringContainsString((string) $mailMessage->viewData['actionUrl'], $text);
            $this->assertNoDefaultEnglishLaravelCopy($html, $text);

            return true;
        });
    }

    public function test_email_verification_email_uses_custom_yayasan_branding(): void
    {
        Notification::fake();

        $admin = User::factory()->unverified()->create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi@himmatunayat.org',
        ]);

        $this->actingAs($admin)
            ->post(route('verification.send'))
            ->assertRedirect();

        Notification::assertSentTo($admin, VerifyEmail::class, function (VerifyEmail $notification) use ($admin): bool {
            $mailMessage = $notification->toMail($admin);

            $this->assertInstanceOf(MailMessage::class, $mailMessage);
            $this->assertNull($mailMessage->markdown);
            $this->assertSame('Verifikasi Alamat Email — Yayasan Himmatun Ayat Bandung', $mailMessage->subject);
            $this->assertIsArray($mailMessage->view);
            $this->assertSame('emails.auth.verify-email', $mailMessage->view['html']);
            $this->assertSame('emails.auth.verify-email-text', $mailMessage->view['text']);

            $html = view($mailMessage->view['html'], $mailMessage->viewData)->render();
            $text = view($mailMessage->view['text'], $mailMessage->viewData)->render();

            $this->assertBrandElementsPresent($html, $text);
            $this->assertStringContainsString('Dewi Lestari', $html);
            $this->assertStringContainsString('dewi@himmatunayat.org', $html);
            $this->assertStringContainsString('Verifikasi Alamat Email', $html);
            $this->assertStringContainsString(e((string) $mailMessage->viewData['actionUrl']), $html);
            $this->assertStringContainsString((string) $mailMessage->viewData['actionUrl'], $text);
            $this->assertNoDefaultEnglishLaravelCopy($html, $text);

            return true;
        });
    }

    public function test_email_otp_notification_uses_custom_yayasan_branding(): void
    {
        $admin = User::factory()->withTwoFactor()->create([
            'name' => 'Hasanuddin',
            'email' => 'hasan@himmatunayat.org',
        ]);

        $notification = new EmailOtpNotification('482910', 'verifikasi login dari perangkat baru');
        $mailMessage = $notification->toMail($admin);

        $this->assertInstanceOf(MailMessage::class, $mailMessage);
        $this->assertNull($mailMessage->markdown);
        $this->assertSame('Kode Keamanan OTP — Yayasan Himmatun Ayat Bandung', $mailMessage->subject);
        $this->assertIsArray($mailMessage->view);
        $this->assertSame('emails.auth.email-otp', $mailMessage->view['html']);
        $this->assertSame('emails.auth.email-otp-text', $mailMessage->view['text']);

        $html = view($mailMessage->view['html'], $mailMessage->viewData)->render();
        $text = view($mailMessage->view['text'], $mailMessage->viewData)->render();

        $this->assertBrandElementsPresent($html, $text);
        $this->assertStringContainsString('Hasanuddin', $html);
        $this->assertStringContainsString('hasan@himmatunayat.org', $html);
        $this->assertStringContainsString('482910', $html);
        $this->assertStringContainsString('verifikasi login dari perangkat baru', $html);
        $this->assertStringContainsString(EmailOtpService::EXPIRY_MINUTES.' menit', $html);
        $this->assertStringContainsString((string) EmailOtpService::MAX_ATTEMPTS, $html);
        $this->assertStringContainsString('482910', $text);
        $this->assertNoDefaultEnglishLaravelCopy($html, $text);
    }

    private function assertBrandElementsPresent(string $html, string $text): void
    {
        $this->assertStringContainsString('#1B4332', $html);
        $this->assertStringContainsString('#2D6A4F', $html);
        $this->assertStringContainsString('logo-himmatun-ayat.png', $html);
        $this->assertStringContainsString('Jalan Cibiru Indah VII', $html);
        $this->assertStringContainsString('Yayasan Himmatun Ayat Bandung', $html);
        $this->assertStringContainsString('Jalan Cibiru Indah VII', $text);
        $this->assertStringContainsString('YAYASAN HIMMATUN AYAT BANDUNG', $text);
    }

    private function assertNoDefaultEnglishLaravelCopy(string $html, string $text): void
    {
        $defaultStrings = [
            'You are receiving this email because we received a password reset request',
            'Please click the button below to verify your email address',
            'If you did not create an account, no further action is required',
            'If you did not request a password reset, no further action is required',
            'All rights reserved',
        ];

        foreach ($defaultStrings as $needle) {
            $this->assertStringNotContainsString($needle, $html);
            $this->assertStringNotContainsString($needle, $text);
        }
    }
}
