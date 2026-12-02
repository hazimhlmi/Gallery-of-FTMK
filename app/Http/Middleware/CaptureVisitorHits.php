<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\User;

class CaptureVisitorHits
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. If user is already logged in (as web user, staff, or admin), do nothing
        if (Auth::check() || Auth::guard('staff')->check() || Auth::guard('admin')->check()) {
            return $next($request);
        }

        // 2. If we already converted this session, do nothing (prevent double creation)
        if (session('visitor_converted')) {
            Log::info('Visitor already converted.');
            return $next($request);
        }

        // 3. Increment hits
        $hits = session('visitor_hits', 0) + 1;
        session(['visitor_hits' => $hits]);

        Log::info("Visitor hits: {$hits}");

        // 4. Check limit (5 hits)
        if ($hits >= 5) {
            Log::info('Hit limit reached. Converting to user...');
            $this->convertVisitorToUser();
        }

        return $next($request);
    }

    private function convertVisitorToUser()
    {
        try {
            // Create random guest user
            $randomId = Str::random(6);

            $user = User::create([
                'name' => "Guest User {$randomId}",
            ]);

            Log::info("User created: {$user->id}");

            // Auto Login
            Auth::login($user);

            // Mark session as converted
            session(['visitor_converted' => true]);

        } catch (\Exception $e) {
            Log::error('Auto-registration failed: ' . $e->getMessage());
        }
    }
}
