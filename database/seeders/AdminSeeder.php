<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'name'=> 'admin',
            'email'=> 'admin@gmail.com',
            'email_verified_at'=> now(),
            'password'=>'password',
            // 'remember_token'=>Str::random(10),
        ]);
        $user->assignRole('writer', 'admin');

        $user1 = User::create([
            'name'=>'subadmin',
            'email'=>'subadmin@gmail.com',
            'email_verified_at'=>now(),
            'password'=>'password',
        ]);
        $user1->assignRole('writer');
    }
}
