<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class WarkopSetRole extends Command
{
    protected $signature = 'warkop:set-role {email : Email pengguna yang sudah terdaftar} {role : admin atau kasir}';

    protected $description = 'Atur role akun Warkop Io melalui terminal server';

    public function handle(): int
    {
        $email = trim((string) $this->argument('email'));
        $role = (string) $this->argument('role');

        if (! in_array($role, ['admin', 'kasir'], true)) {
            $this->error('Role hanya boleh admin atau kasir.');
            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();
        if (! $user) {
            $this->error('Akun dengan email tersebut tidak ditemukan.');
            return self::FAILURE;
        }

        if ($user->role === 'admin' && $user->is_active && $role !== 'admin'
            && User::where('role', 'admin')->where('is_active', true)->count() <= 1) {
            $this->error('Tidak bisa mengubah satu-satunya Admin aktif menjadi Kasir.');
            return self::FAILURE;
        }

        $user->update(['role' => $role]);
        $this->info("Role akun {$email} berhasil diubah menjadi {$role}.");
        return self::SUCCESS;
    }
}
