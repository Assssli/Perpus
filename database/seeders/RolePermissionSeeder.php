<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Permission::create(['name'=>'tambah-user']);
        Permission::create(['name'=>'edit-user']);
        Permission::create(['name'=>'hapus-user']);
        Permission::create(['name'=>'lihat-user']);

        Permission::create(['name'=>'tambah-anggota']);
        Permission::create(['name'=>'edit-anggota']);
        Permission::create(['name'=>'hapus-anggota']);
        Permission::create(['name'=>'lihat-anggota']);

        Permission::create(['name'=>'tambah-buku']);
        Permission::create(['name'=>'edit-buku']);
        Permission::create(['name'=>'hapus-buku']);
        Permission::create(['name'=>'lihat-buku']);

        Role::create(['name'=>'admin']);
        Role::create(['name'=>'staff']);

        $roleAdmin = role::findByName('admin');
        $roleAdmin->givePermissionTo('tambah-user');
        $roleAdmin->givePermissionTo('edit-user');
        $roleAdmin->givePermissionTo('hapus-user');
        $roleAdmin->givePermissionTo('lihat-user');

        $roleStaff = role::findByName('staff');
        $roleStaff->givePermissionTo('tambah-buku');
        $roleStaff->givePermissionTo('edit-buku');
        $roleStaff->givePermissionTo('hapus-buku');
        $roleStaff->givePermissionTo('lihat-buku');
    }
}
