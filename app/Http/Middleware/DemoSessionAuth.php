<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class DemoSessionAuth
{
    /**
     * Authenticate via standard Laravel session or fall back to an in-memory
     * demo User when the local database is offline or unseeded.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check() && $request->session()->has('demo_user')) {
            $data = $request->session()->get('demo_user');

            if (is_array($data) && isset($data['role'])) {
                $user = new User();
                $user->forceFill($data);
                $user->exists = true;
                Auth::setUser($user);
            }
        }

        if (!Auth::check()) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Unauthenticated.'], 401)
                : redirect()->guest(route('login'));
        }

        return $next($request);
    }
}
