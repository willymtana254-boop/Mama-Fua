<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('app.admin_email');
        $password = config('app.admin_password');

        if (! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL)
            || ! is_string($password) || $password === '') {
            throw new \RuntimeException('Set valid ADMIN_EMAIL and ADMIN_PASSWORD values before seeding the administrator.');
        }

        User::updateOrCreate(['email' => $email],[
            'name'=>'Admin',
            'password'=> Hash::make($password),
            'role' => 'admin',
        ]);
    }
}