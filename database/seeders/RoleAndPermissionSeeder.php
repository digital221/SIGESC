<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Gestion des citoyens
            'view_citizens',
            'create_citizens',
            'edit_citizens',
            'delete_citizens',

            // Gestion des cartes consulaires
            'view_cards',
            'create_cards',
            'edit_cards',
            'delete_cards',
            'approve_cards',

            // Gestion des utilisateurs
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',

            // Paramètres système
            'view_settings',
            'edit_settings',
            'manage_settings',

            // Rapports
            'view_reports',
            'export_reports',

            // Documents
            'view_documents',
            'create_documents',
            'edit_documents',
            'delete_documents',

            // Impression
            'print_documents',
            'manage_printers',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create roles and assign permissions
        $roles = [
            'admin' => $permissions, // Admin a toutes les permissions
            'supervisor' => [
                'view_citizens',
                'create_citizens',
                'edit_citizens',
                'view_cards',
                'create_cards',
                'edit_cards',
                'approve_cards',
                'view_users',
                'view_settings',
                'view_reports',
                'export_reports',
                'view_documents',
                'create_documents',
                'edit_documents',
                'print_documents',
            ],
            'agent' => [
                'view_citizens',
                'create_citizens',
                'edit_citizens',
                'view_cards',
                'create_cards',
                'view_documents',
                'create_documents',
                'print_documents',
            ],
        ];

        foreach ($roles as $role => $permissions) {
            $role = Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
            $role->syncPermissions($permissions);
        }
    }
}
