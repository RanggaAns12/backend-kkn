<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions (Just examples for enterprise CRM/CMS)
        $permissions = [
            'view users',
            'create users',
            'edit users',
            'delete users',
            'manage settings',
            'manage content'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create Roles
        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin']);
        $editorRole = Role::firstOrCreate(['name' => 'editor']);
        
        $editorRole->syncPermissions(['manage content']);
        // Super admin inherits all via Gate rule in AuthServiceProvider/AppServiceProvider

        // Assign super-admin to first user if exists
        $user = User::first();
        if ($user) {
            $user->assignRole($superAdminRole);
        }
    }
}
