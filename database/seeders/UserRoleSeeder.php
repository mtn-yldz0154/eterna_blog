<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'roleToken' => uniqid('admin_', true),
                'roleName' => 'Admin',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'roleToken' => uniqid('writer_', true),
                'roleName' => 'Writer',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'roleToken' => uniqid('user_', true),
                'roleName' => 'User',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('user_roles')->insert($roles);
    }
}
