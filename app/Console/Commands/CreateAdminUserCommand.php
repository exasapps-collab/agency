<?php

namespace App\Console\Commands;

use App\Models\Branch;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUserCommand extends Command
{
    protected $signature = 'omna:create-admin
                            {--name= : Nama lengkap Super Admin}
                            {--email= : Email login Super Admin}
                            {--password= : Kata sandi (minimal 8 karakter)}';

    protected $description = 'Buat akun Super Admin awal untuk Omna Agency';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Nama lengkap Super Admin', 'Super Administrator');
        $email = $this->option('email') ?: $this->ask('Email Super Admin');
        $password = $this->option('password') ?: $this->secret('Kata sandi (minimal 8 karakter)');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Format email tidak valid.');

            return self::FAILURE;
        }

        if (strlen((string) $password) < 8) {
            $this->error('Kata sandi minimal 8 karakter.');

            return self::FAILURE;
        }

        $hq = Branch::query()->where('code', 'HQ')->first() ?? Branch::query()->first();
        $role = Role::query()->where('name', 'super_admin')->first();

        if (! $role) {
            $this->error('Role super_admin belum tersedia. Jalankan php artisan db:seed terlebih dahulu.');

            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'branch_id' => $hq?->id,
                'name' => $name,
                'password' => Hash::make($password),
                'user_type' => 'staff',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $user->roles()->syncWithoutDetaching([
            $role->id => ['branch_id' => $hq?->id],
        ]);

        $this->info("Super Admin [{$user->email}] berhasil dibuat/diperbarui.");

        return self::SUCCESS;
    }
}
