<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' =>'willymtana254@gmail.com'],[
            'name'=>'Admin',
            'password'=> Hash::make('change-this-password'),
            'role' => 'admin',
        ]);
    }
}