<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Services\EmailOtpService;
use App\Services\TrustedDeviceService;
use Closure;
use Illuminate\Auth\Events\Failed;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Http\Request;
use Illuminate\Support\Timebox;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\LoginRateLimiter;

class RedirectIfEmailOtpRequired
{
    /**
     * Create a new pipeline action instance.
     */
    public function __construct(
        protected StatefulGuard $guard,
        protected LoginRateLimiter $limiter,
        protected TrustedDeviceService $trustedDeviceService,
        protected EmailOtpService $emailOtpService
    ) {}

    /**
     * Handle the incoming login request and enforce Email OTP on untrusted devices.
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $user = $this->validateCredentials($request);

        if (! $user instanceof User || ! $user->isAdmin() || ! $user->hasVerifiedEmail()) {
            return $next($request);
        }

        if ($this->trustedDeviceService->isDeviceTrusted($request, $user)) {
            return $next($request);
        }

        $request->session()->regenerate();
        $request->session()->put([
            'login.otp_required' => true,
            'login.id' => $user->getKey(),
            'login.remember' => $request->boolean('remember'),
        ]);

        $this->emailOtpService->generateAndSend(
            $user,
            'login_new_device',
            'verifikasi login dari perangkat baru'
        );

        return $request->wantsJson()
            ? response()->json(['email_otp' => true])
            : redirect()->route('admin.email-otp.show')
                ->with('status', 'Kode verifikasi telah dikirim ke alamat email Anda.');
    }

    /**
     * Validate the user's login credentials safely using a constant-time Timebox.
     */
    protected function validateCredentials(Request $request): mixed
    {
        if (Fortify::$authenticateUsingCallback) {
            return tap(call_user_func(Fortify::$authenticateUsingCallback, $request), function ($user) use ($request): void {
                if (! $user) {
                    $this->fireFailedEvent($request);

                    $this->throwFailedAuthenticationException($request);
                }
            });
        }

        $provider = $this->guard->getProvider();

        return (new Timebox)->call(function () use ($request, $provider) {
            return tap($provider->retrieveByCredentials($request->only(Fortify::username(), 'password')), function ($user) use ($provider, $request): void {
                if (! $user || ! $provider->validateCredentials($user, ['password' => $request->password])) {
                    $this->fireFailedEvent($request, $user);

                    $this->throwFailedAuthenticationException($request);
                }

                if (config('hashing.rehash_on_login', true) && method_exists($provider, 'rehashPasswordIfRequired')) {
                    $provider->rehashPasswordIfRequired($user, ['password' => $request->password]);
                }
            });
        }, 200000);
    }

    /**
     * Fire the failed authentication attempt event.
     */
    protected function fireFailedEvent(Request $request, mixed $user = null): void
    {
        event(new Failed($this->guard?->name ?? config('fortify.guard'), $user, [
            Fortify::username() => $request->{Fortify::username()},
            'password' => $request->password,
        ]));
    }

    /**
     * Increment the login rate limiter and throw a failed authentication exception.
     *
     * @throws ValidationException
     */
    protected function throwFailedAuthenticationException(Request $request): never
    {
        $this->limiter->increment($request);

        throw ValidationException::withMessages([
            Fortify::username() => [trans('auth.failed')],
        ]);
    }
}
