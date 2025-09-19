<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('pass'),
            'role' => 'admin'
        ]);
        $admin->assignRole('admin');

        $pengguna = User::create([
            'name' => 'Pengguna',
            'email' => 'pengguna@gmail.com',
            'password' => bcrypt('pass'),
            'role' => 'pengguna'
        ]);
        $pengguna->assignRole('pengguna');

        $driver = User::create([
            'name' => 'Driver',
            'email' => 'driver@gmail.com',
            'password' => bcrypt('pass'),
            'role' => 'driver'
        ]);
        $driver->assignRole('driver');
    }
}
