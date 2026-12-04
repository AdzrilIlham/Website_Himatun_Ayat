<?php

namespace App\Providers;

use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Http\Controllers\Admin\TwoFactorChallengeController;
use App\Http\Responses\GenericFailedPasswordResetLinkRequestResponse;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse as FailedPasswordResetLinkRequestResponseContract;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Controllers\TwoFactorAuthenticatedSessionController;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind generic response for failed password reset link requests to prevent account enumeration
        $this->app->singleton(
            FailedPasswordResetLinkRequestResponseContract::class,
            GenericFailedPasswordResetLinkRequestResponse::class
        );

        // Bind custom TwoFactorAuthenticatedSessionController to support multi-factor login pipeline with Email OTP
        $this->app->bind(
            TwoFactorAuthenticatedSessionController::class,
            TwoFactorChallengeController::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        // Configure default password policy (minimum 8 characters)
        Password::defaults(function () {
            return Password::min(8);
        });

        // Set 7-day Remember Me duration on the session guard (7 * 24 * 60 = 10,080 minutes)
        $this->app->resolving(StatefulGuard::class, function ($guard) {
            if (method_exists($guard, 'setRememberDuration')) {
                $guard->setRememberDuration(7 * 24 * 60);
            }
        });

        // Register custom Fortify view responses matching the application design system
        Fortify::loginView(fn () => view('admin.auth.login'));
        Fortify::twoFactorChallengeView(fn () => view('admin.auth.two-factor-challenge'));
        Fortify::requestPasswordResetLinkView(fn () => view('admin.auth.forgot-password'));
        Fortify::resetPasswordView(fn (Request $request) => view('admin.auth.reset-password', ['request' => $request]));
        Fortify::verifyEmailView(fn () => view('admin.auth.verify-email'));
        Fortify::confirmPasswordView(fn () => view('admin.auth.confirm-password'));

        // Customize authentication email templates to match Yayasan Himmatun Ayat design system
        ResetPassword::toMailUsing(function (mixed $notifiable, #[\SensitiveParameter] string $token): MailMessage {
            $actionUrl = url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));
            $expireMinutes = (int) config('auth.passwords.'.config('auth.defaults.passwords').'.expire', 60);

            return (new MailMessage)
                ->subject('Atur Ulang Password — Yayasan Himmatun Ayat Bandung')
                ->view([
                    'html' => 'emails.auth.reset-password',
                    'text' => 'emails.auth.reset-password-text',
                ], [
                    'user' => $notifiable,
                    'actionUrl' => $actionUrl,
                    'expireMinutes' => $expireMinutes,
                    'whatsappAdmin' => (string) config('app.whatsapp_admin', '6285862033063'),
                ]);
        });

        VerifyEmail::toMailUsing(function (mixed $notifiable, string $url): MailMessage {
            $expireMinutes = (int) config('auth.verification.expire', 60);

            return (new MailMessage)
                ->subject('Verifikasi Alamat Email — Yayasan Himmatun Ayat Bandung')
                ->view([
                    'html' => 'emails.auth.verify-email',
                    'text' => 'emails.auth.verify-email-text',
                ], [
                    'user' => $notifiable,
                    'actionUrl' => $url,
                    'expireMinutes' => $expireMinutes,
                    'whatsappAdmin' => (string) config('app.whatsapp_admin', '6285862033063'),
                ]);
        });

        // Configure login rate limiter: 5 attempts per minute per email + IP, plus account-level cap
        RateLimiter::for('login', function (Request $request) {
            $email = Str::transliterate(Str::lower((string) $request->input(Fortify::username())));

            return [
                Limit::perMinute(5)->by($email.'|'.$request->ip()),
                Limit::perMinute(10)->by('login-account:'.$email),
            ];
        });

        // Configure two-factor rate limiter: 5 attempts per minute per IP and per challenged account
        RateLimiter::for('two-factor', function (Request $request) {
            $loginId = (string) ($request->session()->get('login.id') ?: 'unknown');

            return [
                Limit::perMinute(5)->by($loginId.'|'.$request->ip()),
                Limit::perMinute(5)->by('2fa-account:'.$loginId),
            ];
        });
    }
}
