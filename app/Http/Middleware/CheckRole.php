<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Cek apakah user sudah login (punya token yang valid)
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Silakan login terlebih dahulu.'
            ], 401);
        }

        $userRole = $request->user()->role_id;
        $userRoleValue = (string) ($userRole instanceof \UnitEnum ? $userRole->value : $userRole);


        // 3. Cek apakah role_id user ada di dalam daftar role yang diizinkan route
        $allowedRoles = array_map('trim', $roles);
        if (!in_array($userRoleValue, $allowedRoles)) {
            
            return response()->json([
                'success' => false,
            'message' => "Forbidden. Role Anda ($userRoleValue) tidak diizinkan. Butuh: " . implode(', ', $allowedRoles)
            ], 403); // 403 adalah kode standar HTTP untuk larangan hak akses
        }

        // Jika lolos, biarkan request berlanjut ke Controller
        return $next($request);
    }
}
