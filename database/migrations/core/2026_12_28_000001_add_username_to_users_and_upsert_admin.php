<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique();
        });

        $now = now();

        $username = config('admin.username');
        $email = config('admin.email');
        $password = config('admin.initial_password');

        if (! is_string($password) || $password === '') {
            $password = Str::password(length: 32, symbols: false);
        }

        $admin = DB::table('users')
            ->where('email', $email)
            ->orWhere('username', $username)
            ->first();

        $data = [
            'name' => config('admin.name'),
            'username' => $username,
            'email' => $email,
            'password' => Hash::make($password),
            'updated_at' => $now,
        ];

        if ($admin !== null) {
            DB::table('users')->where('id', $admin->id)->update($data);
        } else {
            DB::table('users')->insert($data + [
                'email_verified_at' => $now,
                'created_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};
