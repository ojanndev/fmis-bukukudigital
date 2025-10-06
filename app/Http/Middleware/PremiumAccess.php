<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PremiumAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Check if user has premium access
        if (!$user->hasPremiumAccess()) {
            // Redirect to a page explaining the premium features
            return redirect()->route('premium.upgrade')
                ->with('error', 'Fitur ini hanya tersedia untuk pengguna premium. Silakan upgrade akun Anda.');
        }

        return $next($request);
    }
}
