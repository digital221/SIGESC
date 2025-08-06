<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SocialAffairsPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Création des permissions pour le module Affaires Sociales
        $permissions = [
            'view_social_cases' => 'Voir les affaires sociales',
            'create_social_cases' => 'Créer des affaires sociales',
            'edit_social_cases' => 'Modifier les affaires sociales',
            'delete_social_cases' => 'Supprimer les affaires sociales',
            'manage_social_cases' => 'Gérer les affaires sociales (workflow)',
            'approve_social_cases' => 'Approuver les affaires sociales',
            'assign_social_cases' => 'Assigner les affaires sociales'
        ];

        foreach ($permissions as $name => $description) {
            Permission::firstOrCreate(
                ['name' => $name],
                ['guard_name' => 'web']
            );
        }

        // Attribution des permissions aux rôles
        $adminRole = Role::where('name', 'admin')->first();
        $supervisorRole = Role::where('name', 'supervisor')->first();
        $employeeRole = Role::where('name', 'employee')->first();

        if ($adminRole) {
            $adminRole->givePermissionTo(array_keys($permissions));
        }

        if ($supervisorRole) {
            $supervisorRole->givePermissionTo([
                'view_social_cases',
                'create_social_cases',
                'edit_social_cases',
                'manage_social_cases',
                'approve_social_cases',
                'assign_social_cases'
            ]);
        }

        if ($employeeRole) {
            $employeeRole->givePermissionTo([
                'view_social_cases',
                'create_social_cases',
                'edit_social_cases'
            ]);
        }

        $this->command->info('Permissions du module Affaires Sociales créées et assignées avec succès.');
    }
}
