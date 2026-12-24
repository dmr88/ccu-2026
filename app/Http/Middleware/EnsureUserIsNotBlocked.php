<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Разлогинивает заблокированного пользователя и показывает причину блокировки (AUTH-06).
 */
class EnsureUserIsNotBlocked
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->is_blocked) {
            $reason = $user->block_reason ?: 'Обратитесь в поддержку платформы.';

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors(['email' => __('site.auth.blocked', ['reason' => $reason])]);
        }

        return $next($request);
    }
}
