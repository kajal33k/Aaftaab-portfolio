<?php

namespace App\Http\Middleware;

use App\Models\YouTube\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $plainToken = $request->bearerToken();

        if (! $plainToken) {
            abort(401, 'Missing bearer token.');
        }

        $token = ApiToken::where('token_hash', hash('sha256', $plainToken))
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->first();

        if (! $token) {
            abort(401, 'Invalid API token.');
        }

        $token->update(['last_used_at' => now()]);
        auth()->setUser($token->user);

        return $next($request);
    }
}
