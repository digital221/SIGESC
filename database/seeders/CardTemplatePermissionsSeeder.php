<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use jeremykenedy\LaravelRoles\Models\Permission;
use jeremykenedy\LaravelRoles\Models\Role;

class CardTemplatePermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Permissions pour les templates de cartes
        $permissions = [
            [
                'name' => 'view_templates',
                'slug' => 'view.templates',
                'description' => 'Voir les templates de cartes',
                'model' => 'Permission',
            ],
            [
                'name' => 'create_templates',
                'slug' => 'create.templates',
                'description' => 'Créer des templates de cartes',
                'model' => 'Permission',
            ],
            [
                'name' => 'edit_templates',
                'slug' => 'edit.templates',
                'description' => 'Modifier les templates de cartes',
                'model' => 'Permission',
            ],
            [
                'name' => 'delete_templates',
                'slug' => 'delete.templates',
                'description' => 'Supprimer les templates de cartes',
                'model' => 'Permission',
            ],
            [
                'name' => 'manage_templates',
                'slug' => 'manage.templates',
                'description' => 'Gérer tous les templates de cartes',
                'model' => 'Permission',
            ],
        ];

        foreach ($permissions as $permissionData) {
            $permission = Permission::firstOrCreate(
                ['slug' => $permissionData['slug']],
                $permissionData
            );

            $this->command->info("Permission créée/mise à jour: {$permission->name}");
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
        $adminRole = Role::where('slug', 'admin')->first();
        if ($adminRole) {
            $adminPermissions = Permission::whereIn('slug', [
                'view.templates',
                'create.templates',
                'edit.templates',
                'delete.templates',
                'manage.templates'
            ])->get();

            foreach ($adminPermissions as $permission) {
                if (!$adminRole->hasPermission($permission->slug)) {
                    $adminRole->attachPermission($permission);
                    $this->command->info("Permission '{$permission->name}' attribuée au rôle Admin");
                }
            }
        }

        // Rôle Supervisor - Permissions limitées
        $supervisorRole = Role::where('slug', 'supervisor')->first();
        if ($supervisorRole) {
            $supervisorPermissions = Permission::whereIn('slug', [
                'view.templates',
                'create.templates',
                'edit.templates'
            ])->get();

            foreach ($supervisorPermissions as $permission) {
                if (!$supervisorRole->hasPermission($permission->slug)) {
                    $supervisorRole->attachPermission($permission);
                    $this->command->info("Permission '{$permission->name}' attribuée au rôle Supervisor");
                }
            }
        }

        // Rôle Employee - Lecture seule
        $employeeRole = Role::where('slug', 'employee')->first();
        if ($employeeRole) {
            $viewPermission = Permission::where('slug', 'view.templates')->first();
            if ($viewPermission && !$employeeRole->hasPermission($viewPermission->slug)) {
                $employeeRole->attachPermission($viewPermission);
                $this->command->info("Permission 'view.templates' attribuée au rôle Employee");
            }
        }
    }
}
