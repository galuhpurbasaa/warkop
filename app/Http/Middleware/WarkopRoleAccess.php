<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menjaga route lama Warkop Io walaupun route tersebut belum memakai middleware role.
 * Daftar path mengikuti halaman yang ada pada project Warkop Io saat paket dibuat.
 */
class WarkopRoleAccess
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Registrasi akun kasir hanya boleh lewat admin, bukan halaman publik Breeze.
        if ($request->is('register', 'register/*')) {
            abort(404);
        }

        // Jangan pernah izinkan hapus akun melalui Breeze: relasi transaksi memakai cascade.
        if ($request->isMethod('DELETE') && $request->is('profile')) {
            abort(403, 'Akun tidak boleh dihapus karena terkait dengan riwayat transaksi.');
        }

        // Notifikasi pembayaran Midtrans tetap dapat diakses Midtrans.
        // Validasi signature tetap menjadi tanggung jawab controller callback.
        if ($request->is('midtrans/callback')) {
            return $next($request);
        }

        $user = $request->user();

        if ($user && ! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda dinonaktifkan. Hubungi admin.',
            ]);
        }

        $adminOnly = $request->is(
            'dashboard', 'products', 'products/*',
            'laporan', 'laporan/*',
            'pengguna', 'pengguna/*'
        );

        $cashierAllowed = $request->is(
            'pos', 'kasir', 'kasir/*', 'riwayat-transaksi'
        );

        if ($adminOnly || $cashierAllowed || count($roles) > 0) {
            if (! $user) {
                return $request->expectsJson()
                    ? response()->json(['message' => 'Unauthenticated.'], 401)
                    : redirect()->guest(route('login'));
            }

            if (! in_array($user->role, ['admin', 'kasir'], true)) {
                abort(403, 'Role akun tidak dikenal.');
            }

            if (count($roles) > 0 && ! in_array($user->role, $roles, true)) {
                abort(403, 'Anda tidak memiliki akses ke halaman ini.');
            }

            if ($adminOnly && ! $user->isAdmin()) {
                // Setelah login, akun kasir diarahkan ke halaman POS.
                if ($request->is('dashboard')) {
                    return redirect()->route('pos.index');
                }

                abort(403, 'Halaman ini khusus Admin.');
            }
        }

        return $next($request);
    }
}
