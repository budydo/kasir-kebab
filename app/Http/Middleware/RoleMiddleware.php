<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Accepts a comma-separated list of roles.
     */
    public function handle(Request $request, Closure $next, string $roles = null)
    {
        $user = Auth::user();

        // diagnostic logging untuk mengetahui role user dan aturan yang diharapkan
        \Log::info('RoleMiddleware: handle', [
            'user_id' => $user->id ?? null,
            'user_role' => $user->role ?? null,
            'required_roles' => $roles,
            'path' => $request->path(),
            'method' => $request->method(),
        ]);

        // jika belum login, arahkan ke halaman login (biarkan middleware 'auth' juga menangani)
        if (! $user) {
            // jika request mengharapkan JSON, kembalikan 401 untuk konsistensi API
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->guest(route('login'));
        }

        if (! $roles) {
            return $next($request);
        }

        // Support both comma and pipe separators (e.g. "cashier,owner" or "cashier|owner")
        $allowed = array_map('trim', preg_split('/[,\|]/', $roles));

        if (! in_array($user->role, $allowed)) {
            // role tidak sesuai -> log dan redirect ke dashboard dengan pesan yang jelas
            \Log::warning('RoleMiddleware: akses ditolak', ['user_id' => $user->id, 'role' => $user->role, 'allowed' => $allowed, 'path' => $request->path()]);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden.'], 403);
            }

            return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
