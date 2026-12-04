<?php

namespace App\Http\Middleware;

use App\Models\SecurityAuditLog;
use App\Models\User;
use App\Services\EmailOtpService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ConvertRememberToChallenge
{
    public const MAX_REMEMBER_DAYS = 7;

    public function __construct(
        protected EmailOtpService $emailOtpService
    ) {}

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::guard('web');

        if ($guard->check() && $guard->viaRemember()) {
            /** @var User $user */
            $user = $guard->user();

            // Validate that the remember token was issued within the 7-day policy window (fail-closed if missing)
            $issuedAt = $user->remember_token_issued_at;
            if (! $issuedAt || $issuedAt->diffInDays(now()) > self::MAX_REMEMBER_DAYS) {
                SecurityAuditLog::record('remember_token.expired', $user);
                $guard->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withErrors(['email' => 'Masa berlaku "Ingat Saya" (7 hari) telah habis. Silakan masuk kembali.']);
            }

            // Remember Me must never bypass Email OTP verification.
            if ($user->hasVerifiedEmail()) {
                SecurityAuditLog::record('remember_token.challenge_required', $user);

                $userId = $user->id;
                $guard->logout();
                $request->session()->regenerate();

                $request->session()->put([
                    'login.otp_required' => true,
                    'login.id' => $userId,
                    'login.remember' => true,
                ]);

                $this->emailOtpService->generateAndSend(
                    $user,
                    'login_new_device',
                    'verifikasi keamanan sesi login Anda'
                );

                return redirect()->route('admin.email-otp.show')
                    ->with('status', 'Sesi Anda telah berakhir. Masukkan kode OTP yang dikirim ke email Anda untuk melanjutkan.');
            }
        }

        return $next($request);
    }
}
