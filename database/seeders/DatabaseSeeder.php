<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MasterDataSeeder::class,
            RbacSeeder::class,
        ]);

        // Create initial Super Admin only when configured via environment variables
        // (never hardcode production credentials in source code).
        $adminEmail = env('INITIAL_ADMIN_EMAIL');
        $adminPassword = env('INITIAL_ADMIN_PASSWORD');

        if ($adminEmail && $adminPassword) {
            $hq = Branch::query()->where('code', 'HQ')->first();
            $superAdminRole = Role::query()->where('name', 'super_admin')->first();

            $admin = User::updateOrCreate(
                ['email' => $adminEmail],
                [
                    'branch_id' => $hq?->id,
                    'name' => env('INITIAL_ADMIN_NAME', 'Super Administrator'),
                    'password' => Hash::make($adminPassword),
                    'user_type' => 'staff',
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );

            if ($superAdminRole) {
                $admin->roles()->syncWithoutDetaching([
                    $superAdminRole->id => ['branch_id' => $hq?->id],
                ]);
            }
        }
    }
}
