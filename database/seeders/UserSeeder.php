<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = DB::table('user_roles')->where('roleName', 'Admin')->first();

        if ($adminRole) {
            $existingAdmin = DB::table('users')->where('email', 'admin@eterna.com')->first();

            if (!$existingAdmin) {
                DB::table('users')->insert([
                    'userToken' => uniqid('', true),
                    'roleToken' => $adminRole->roleToken,
                    'name' => 'Admin',
                    'lastName' => 'admin',
                    'username' => 'admin',
                    'pp' => 'default.png',
                    'email' => 'admin@eterna.com',
                    'phone' => '0000000000',
                    'password' => Hash::make('123Asd**'),
                    'verified' => 1,
                    'status' => 1,
                    'email_verified_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
