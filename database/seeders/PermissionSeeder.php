<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Désactiver les contraintes de clés étrangères
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Supprimer tous les rôles et permissions existants
        DB::table('role_has_permissions')->truncate();
        DB::table('model_has_roles')->truncate();
        DB::table('model_has_permissions')->truncate();
        Role::query()->delete();
        Permission::query()->delete();

        // Réactiver les contraintes de clés étrangères
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Créer les permissions
        $permissions = [
            // Utilisateurs
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            'manage_users',
            // Cartes
            'view_cards',
            'create_cards',
            'edit_cards',
            'delete_cards',
            'manage_cards',
            'approve_cards',
            // Citoyens
            'view_citizens',
            'create_citizens',
            'edit_citizens',
            'delete_citizens',
            'manage_citizens',
            // Paramètres
            'view_settings',
            'manage_settings',
        ];
        foreach ($permissions as $perm) {
            Permission::create(['name' => $perm]);
        }

        // Créer les rôles système
        $admin = Role::create(['name' => 'admin']);
        $supervisor = Role::create(['name' => 'supervisor']);
        $agent = Role::create(['name' => 'agent']);
        $manager = Role::create(['name' => 'manager']);
        $superAdmin = Role::create(['name' => 'super admin']);

        // Attribuer toutes les permissions à admin et super admin
        $admin->givePermissionTo(Permission::all());
        $superAdmin->givePermissionTo(Permission::all());

        // Supervisor : accès avancé mais pas tout
        $supervisor->givePermissionTo([
            'view_users',
            'view_cards',
            'create_cards',
            'edit_cards',
            'approve_cards',
            'view_citizens',
            'create_citizens',
            'edit_citizens',
            'view_settings',
            'manage_settings',
        ]);

        // Agent : accès limité
        $agent->givePermissionTo([
            'view_cards',
            'create_cards',
            'edit_cards',
            'view_citizens',
            'create_citizens',
            'edit_citizens',
        ]);

        // Manager : accès personnalisable (exemple)
        $manager->givePermissionTo([
            'view_users',
            'view_cards',
            'view_citizens',
            'view_settings',
        ]);
    }
}
