<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin',
            'email'    => 'sokyang@gmail.com',
            'password' => bcrypt('123456'),
            'is_admin' => true,
        ]);
    }
}
