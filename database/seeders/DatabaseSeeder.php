<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('app.admin.password')
            ?: throw new RuntimeException('Set ADMIN_PASSWORD in .env before seeding.');

        User::firstOrNew(['email' => config('app.admin.email')])
            ->forceFill(['name' => 'Admin', 'password' => $password, 'role' => 'admin', 'is_active' => true])
            ->save();

        $this->call([DemoContentSeeder::class, BusinessSeeder::class]);
    }
}
