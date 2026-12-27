<?php

namespace Database\Seeders;

use App\Models\Core\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class CoreSeeder extends Seeder
{
    public function run(): void
    {
        Setting::put(
            'home_statement',
            'Música, software y políticas públicas: tres oficios, tres formas de mirar el mismo mundo.',
        );
        Setting::put('contact_email', 'hola@example.com');
        Setting::put('github_url', '');
        Setting::put('linkedin_url', '');

        User::query()->updateOrCreate(
            ['email' => 'admin@portfolio.test'],
            ['name' => 'Pedro Cuomo Ghio', 'password' => 'password'],
        );
    }
}
