<?php

namespace App\Services;

use App\Models\EmailOtp;
use App\Models\SecurityAuditLog;
use App\Models\User;
use App\Notifications\EmailOtpNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EmailOtpService
{
    public const EXPIRY_MINUTES = 5;

    public const MAX_ATTEMPTS = 5;

    /**
     * Hash the raw 6-digit OTP using HMAC-SHA256 with an application-derived key.
     */
    public function hashOtp(string $code): string
    {
        $appKey = config('app.key') ?: 'base64:fallback-key';

        return hash_hmac('sha256', trim($code), $appKey);
    }

    /**
     * Generate and dispatch a new OTP for the given user and purpose.
     * Automatically invalidates previous active OTPs for the same user and purpose.
     */
    public function generateAndSend(User $user, string $purpose, string $purposeDescription = 'verifikasi keamanan'): EmailOtp
    {
        // Generate cryptographically secure 6-digit OTP
        $rawCode = (string) random_int(100000, 999999);
        $codeHash = $this->hashOtp($rawCode);

        $otp = DB::transaction(function () use ($user, $purpose, $codeHash) {
            // Invalidate any existing unconsumed OTPs for this user and purpose
            EmailOtp::where('user_id', $user->id)
                ->where('purpose', $purpose)
                ->whereNull('consumed_at')
                ->update(['consumed_at' => now()]);

            return EmailOtp::create([
                'user_id' => $user->id,
                'purpose' => $purpose,
                'code_hash' => $codeHash,
                'attempts' => 0,
                'expires_at' => now()->addMinutes(self::EXPIRY_MINUTES),
                'ip_address' => request()->ip(),
            ]);
        });

        // Audit log issuance (NEVER log the raw OTP value)
        SecurityAuditLog::record('email_otp.issued', $user, [
            'purpose' => $purpose,
            'otp_id' => $otp->id,
            'expires_at' => $otp->expires_at->toIso8601String(),
        ]);

        // Send notification directly
        $user->notify(new EmailOtpNotification($rawCode, $purposeDescription));

        return $otp;
    }

    /**
     * Verify and consume an OTP atomically under a single row lock.
     * Failed attempts and lockouts are committed before throwing ValidationException.
     *
     * @throws ValidationException
     */
    public function verifyAndConsume(User $user, string $purpose, string $rawCode): bool
    {
        $inputHash = $this->hashOtp($rawCode);

        /** @var array{ok: bool, event: string, meta: array<string, mixed>, message?: string} $result */
        $result = DB::transaction(function () use ($user, $purpose, $inputHash): array {
            /** @var EmailOtp|null $otp */
            $otp = EmailOtp::where('user_id', $user->id)
                ->where('purpose', $purpose)
                ->whereNull('consumed_at')
                ->latest()
                ->lockForUpdate()
                ->first();

            if (! $otp) {
                return [
                    'ok' => false,
                    'event' => 'email_otp.failed_missing',
                    'meta' => ['purpose' => $purpose],
                    'message' => 'Kode OTP tidak ditemukan atau telah kedaluwarsa. Silakan minta kode baru.',
                ];
            }

            if ($otp->expires_at->isPast()) {
                $otp->update(['consumed_at' => now()]);

                return [
                    'ok' => false,
                    'event' => 'email_otp.expired',
                    'meta' => ['purpose' => $purpose, 'otp_id' => $otp->id],
                    'message' => 'Kode OTP telah kedaluwarsa. Silakan minta kode baru.',
                ];
            }

            if ($otp->attempts >= self::MAX_ATTEMPTS) {
                $otp->update(['consumed_at' => now()]);

                return [
                    'ok' => false,
                    'event' => 'email_otp.max_attempts_exceeded',
                    'meta' => ['purpose' => $purpose, 'otp_id' => $otp->id],
                    'message' => 'Batas percobaan OTP terlampaui. Silakan minta kode baru.',
                ];
            }

            $otp->increment('attempts');
            $otp->refresh();

            if (! hash_equals($otp->code_hash, $inputHash)) {
                $remaining = self::MAX_ATTEMPTS - $otp->attempts;
                $message = $remaining <= 0
                    ? 'Kode OTP salah. Batas percobaan habis, silakan minta kode baru.'
                    : "Kode OTP salah. Sisa {$remaining} kesempatan percobaan.";

                if ($remaining <= 0) {
                    $otp->update(['consumed_at' => now()]);
                }

                return [
                    'ok' => false,
                    'event' => 'email_otp.failed_code',
                    'meta' => [
                        'purpose' => $purpose,
                        'otp_id' => $otp->id,
                        'attempts' => $otp->attempts,
                    ],
                    'message' => $message,
                ];
            }

            $otp->update(['consumed_at' => now()]);

            return [
                'ok' => true,
                'event' => 'email_otp.verified_success',
                'meta' => [
                    'purpose' => $purpose,
                    'otp_id' => $otp->id,
                ],
            ];
        });

        SecurityAuditLog::record($result['event'], $user, $result['meta']);

        if (! $result['ok']) {
            throw ValidationException::withMessages([
                'code' => [$result['message'] ?? 'Kode OTP tidak valid.'],
            ]);
        }

        return true;
    }
}
