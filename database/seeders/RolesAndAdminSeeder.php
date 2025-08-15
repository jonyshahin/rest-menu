<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $perms = ['manage:menus', 'manage:items', 'manage:media', 'manage:branches', 'view:analytics'];
        foreach ($perms as $p) Permission::findOrCreate($p);

        $owner = Role::findOrCreate('owner');
        $manager = Role::findOrCreate('manager');
        $staff = Role::findOrCreate('staff');

        $owner->syncPermissions($perms);
        $manager->syncPermissions($perms);
        $staff->syncPermissions(['manage:items', 'manage:media']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => Hash::make('password')]
        );
        $admin->assignRole('owner');
    }
}
