<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ConsularCertificatePermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Création des permissions pour Certificats Consulaires
        $permissions = [
            'consular-certificates.view',
            'consular-certificates.create', 
            'consular-certificates.edit',
            'consular-certificates.delete',
            'consular-certificates.submit',
            'consular-certificates.review',
            'consular-certificates.approve',
            'consular-certificates.reject',
            'consular-certificates.issue',
            'consular-certificates.collect',
            'consular-certificates.dashboard'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $this->command->info('Permissions Certificats Consulaires créées avec succès!');

        // Attribution des permissions aux rôles
        $admin = Role::where('name', 'admin')->first();
        $supervisor = Role::where('name', 'supervisor')->first();
        $employee = Role::where('name', 'employee')->first();

        if ($admin) {
            $admin->givePermissionTo($permissions);
            $this->command->info('Toutes les permissions attribuées au rôle admin');
        }

        if ($supervisor) {
            $supervisor->givePermissionTo([
                'consular-certificates.view',
                'consular-certificates.create',
                'consular-certificates.edit',
                'consular-certificates.submit',
                'consular-certificates.review',
                'consular-certificates.approve',
                'consular-certificates.reject',
                'consular-certificates.issue',
                'consular-certificates.collect',
                'consular-certificates.dashboard'
            ]);
            $this->command->info('Permissions superviseur attribuées');
        }

        if ($employee) {
            $employee->givePermissionTo([
                'consular-certificates.view',
                'consular-certificates.create',
                'consular-certificates.edit',
                'consular-certificates.submit',
                'consular-certificates.dashboard'
            ]);
            $this->command->info('Permissions employé attribuées');
        }
    }
}
