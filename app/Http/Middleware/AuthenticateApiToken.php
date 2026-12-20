<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $bearer = $request->bearerToken();
        if (!$bearer) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $tokenRecord = ApiToken::findByPlainText($bearer);
        if (!$tokenRecord || !$tokenRecord->user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $tokenRecord->forceFill(['last_used_at' => now()])->save();

        Auth::setUser($tokenRecord->user);
        $request->setUserResolver(fn () => $tokenRecord->user);
        $request->attributes->set('api_token', $tokenRecord);

        return $next($request);
    }
}
