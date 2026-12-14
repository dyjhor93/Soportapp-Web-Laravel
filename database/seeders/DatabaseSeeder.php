<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['email' => 'usertest@soportapp.tk'],
            [
                'name' => 'usertest',
                'role' => 'tecnico',
                'password' => Hash::make('123456789'),
            ]
        );

        DB::table('users')->updateOrInsert(
            ['email' => 'admin@soportapp.tk'],
            [
                'name' => 'admin',
                'role' => 'admin',
                'password' => Hash::make('Soportapp&EC@1%Fc34'),
            ]
        );
    }
}
