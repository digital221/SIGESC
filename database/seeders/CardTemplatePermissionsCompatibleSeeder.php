<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CardTemplatePermissionsCompatibleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Permissions pour les templates de cartes
        $permissions = [
            'view templates',
            'create templates',
            'edit templates',
            'delete templates',
            'manage templates',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
            $this->command->info("Permission créée/mise à jour: {$permission}");
        }

        // Attribuer les permissions aux rôles
        $this->assignPermissionsToRoles();
    }

    /**
     * Attribuer les permissions aux rôles appropriés
     */
    private function assignPermissionsToRoles(): void
    {
        // Rôle Admin - Toutes les permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminPermissions = [
            'view templates',
            'create templates', 
            'edit templates',
            'delete templates',
            'manage templates'
        ];

        foreach ($adminPermissions as $permissionName) {
            $permission = Permission::where('name', $permissionName)->first();
            if ($permission && !$adminRole->hasPermissionTo($permission)) {
                $adminRole->givePermissionTo($permission);
                $this->command->info("Permission '{$permissionName}' attribuée au rôle Admin");
            }
        }

        // Rôle Supervisor - Permissions limitées
        $supervisorRole = Role::firstOrCreate(['name' => 'supervisor']);
        $supervisorPermissions = [
            'view templates',
            'create templates',
            'edit templates'
        ];

        foreach ($supervisorPermissions as $permissionName) {
            $permission = Permission::where('name', $permissionName)->first();
            if ($permission && !$supervisorRole->hasPermissionTo($permission)) {
                $supervisorRole->givePermissionTo($permission);
                $this->command->info("Permission '{$permissionName}' attribuée au rôle Supervisor");
            }
        }

        // Rôle Employee - Lecture seule
        $employeeRole = Role::firstOrCreate(['name' => 'employee']);
        $viewPermission = Permission::where('name', 'view templates')->first();
        if ($viewPermission && !$employeeRole->hasPermissionTo($viewPermission)) {
            $employeeRole->givePermissionTo($viewPermission);
            $this->command->info("Permission 'view templates' attribuée au rôle Employee");
        }
    }
}
