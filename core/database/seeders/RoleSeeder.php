<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define roles
        $superadminRole = Role::firstOrCreate(['name' => 'superadmin']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $bendaharaRole = Role::firstOrCreate(['name' => 'bendahara']);

        // Create default superadmin
        $superadmin = User::firstOrCreate(
            ['email' => 'sys.admin@himatif.org'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('X99-SuperSecret!'),
            ]
        );

        $superadmin->assignRole($superadminRole);
    }
}
