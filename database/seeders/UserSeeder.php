<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::create([
            'nama'=>'admin',
            'email'=>'admin@gmail',
            'password'=>bcrypt('admin123'),
            'level'=>'admin'

        ]);
        $admin->assignRole('admin');

        $staff = User::create([
            'nama'=>'staff',
            'email'=>'staff@gmail',
            'password'=>bcrypt('staff123'),
            'level'=>'staff'
            
        ]);
        $staff->assignRole('staff');
    }
}
