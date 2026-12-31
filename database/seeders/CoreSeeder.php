<?php

namespace Database\Seeders;

use App\Models\Core\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CoreSeeder extends Seeder
{
    public function run(): void
    {
        Setting::put('contact_email', 'hola@example.com');
        Setting::put('github_url', '');
        Setting::put('linkedin_url', '');

        $password = config('admin.initial_password');

        if (! is_string($password) || $password === '') {
            $password = Str::password(length: 32, symbols: false);
        }

        User::query()->updateOrCreate(
            ['email' => config('admin.email')],
            [
                'name' => config('admin.name'),
                'username' => config('admin.username'),
                'password' => $password,
            ],
        );
    }
}
