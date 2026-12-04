<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOnboardingCompleted
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // dashboard　アクセス者の制御：オンボーディング未完了者(false)ならonboarding.indexへ
        $user = $request->user();

        if (! $user->hasCompletedOnboarding()) {
            return redirect()->route('onboarding.index');
        }

        return $next($request);
    }
}
