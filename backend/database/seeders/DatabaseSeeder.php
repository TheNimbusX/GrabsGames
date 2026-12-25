<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = config('site.admin');
        if ($admin['email'] && $admin['password']) {
            User::firstOrCreate(['email' => $admin['email']], [
                'name' => $admin['name'],
                'password' => Hash::make($admin['password']),
            ]);
        }

        $this->call([SiteSeeder::class, ContentUpdate20261218::class, ContentUpdate20261219::class, ContentUpdate20261222::class, ContentUpdate20261225::class]);
    }
}
