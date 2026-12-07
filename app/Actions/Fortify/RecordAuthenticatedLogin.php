<?php

namespace App\Actions\Fortify;

use App\Models\SecurityAuditLog;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class RecordAuthenticatedLogin
{
    /**
     * Record remember token issuance timestamp and login audit event.
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $user = $request->user();

        if ($user instanceof User) {
            if ($request->boolean('remember')) {
                $user->forceFill(['remember_token_issued_at' => now()])->save();
            }

            SecurityAuditLog::record('auth.login_success', $user, [
                'via_trusted_device' => $user->hasVerifiedEmail() && $user->isAdmin(),
            ]);
        }

        return $next($request);
    }
}
