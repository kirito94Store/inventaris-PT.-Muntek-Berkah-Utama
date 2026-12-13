<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $user = auth()->user();

        if ($user->role !== $role) {
            // Jika owner mencoba akses menu input/transaksi, alihkan ke dashboard/lihat data
            if ($user->role === 'owner') {
                return redirect()->route('home')->with('error', 'Owner hanya memiliki hak akses lihat data dan konfirmasi persetujuan.');
            }
            return redirect()->route('home')->with('error', 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}