<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AppointmentPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer les permissions pour le module Rendez-vous/Accueil
        $permissions = [
            // Permissions de base CRUD
            'view_appointments' => 'Voir les rendez-vous',
            'create_appointments' => 'Créer des rendez-vous',
            'edit_appointments' => 'Modifier les rendez-vous',
            'delete_appointments' => 'Supprimer les rendez-vous',
            
            // Permissions de gestion avancée
            'manage_appointments' => 'Gérer les rendez-vous (workflow)',
            'confirm_appointments' => 'Confirmer les rendez-vous',
            'checkin_appointments' => 'Enregistrer les arrivées',
            'reschedule_appointments' => 'Reprogrammer les rendez-vous',
            'cancel_appointments' => 'Annuler les rendez-vous',
            
            // Permissions de gestion des créneaux
            'view_time_slots' => 'Voir les créneaux horaires',
            'create_time_slots' => 'Créer des créneaux horaires',
            'edit_time_slots' => 'Modifier les créneaux horaires',
            'delete_time_slots' => 'Supprimer les créneaux horaires',
            'manage_time_slots' => 'Gérer les créneaux horaires',
            
            // Permissions d'accueil et réception
            'reception_checkin' => 'Enregistrer les arrivées à l\'accueil',
            'reception_queue' => 'Gérer la file d\'attente',
            'reception_call_next' => 'Appeler le prochain client',
            'reception_manage_waiting' => 'Gérer les temps d\'attente',
            
            // Permissions de reporting et analytics
            'view_appointments_dashboard' => 'Voir le dashboard des rendez-vous',
            'view_appointments_reports' => 'Voir les rapports de rendez-vous',
            'export_appointments' => 'Exporter les données de rendez-vous',
            'view_appointments_analytics' => 'Voir les analytics des rendez-vous',
            
            // Permissions de scan QR et mobile
            'scan_qr_checkin' => 'Scanner QR pour check-in',
            'mobile_appointments' => 'Accès mobile aux rendez-vous',
            
            // Permissions de configuration
            'configure_appointment_settings' => 'Configurer les paramètres de rendez-vous',
            'manage_appointment_types' => 'Gérer les types de rendez-vous',
            'configure_working_hours' => 'Configurer les horaires de travail'
        ];

        // Créer les permissions
        foreach ($permissions as $name => $description) {
            Permission::firstOrCreate(
                ['name' => $name],
                ['guard_name' => 'web']
            );
            
            $this->command->info("Permission créée : {$name} - {$description}");
        }

        // Assigner les permissions aux rôles existants
        $this->assignPermissionsToRoles();
        
        $this->command->info('Toutes les permissions du module Rendez-vous/Accueil ont été créées et assignées avec succès!');
    }

    /**
     * Assigner les permissions aux rôles
     */
    private function assignPermissionsToRoles(): void
    {
        // Récupérer les rôles
        $adminRole = Role::where('name', 'admin')->first();
        $supervisorRole = Role::where('name', 'supervisor')->first();
        $employeeRole = Role::where('name', 'employee')->first();

        if ($adminRole) {
            // Admin : toutes les permissions
            $adminPermissions = [
                'view_appointments',
                'create_appointments',
                'edit_appointments',
                'delete_appointments',
                'manage_appointments',
                'confirm_appointments',
                'checkin_appointments',
                'reschedule_appointments',
                'cancel_appointments',
                'view_time_slots',
                'create_time_slots',
                'edit_time_slots',
                'delete_time_slots',
                'manage_time_slots',
                'reception_checkin',
                'reception_queue',
                'reception_call_next',
                'reception_manage_waiting',
                'view_appointments_dashboard',
                'view_appointments_reports',
                'export_appointments',
                'view_appointments_analytics',
                'scan_qr_checkin',
                'mobile_appointments',
                'configure_appointment_settings',
                'manage_appointment_types',
                'configure_working_hours'
            ];
            
            $adminRole->givePermissionTo($adminPermissions);
            $this->command->info('Permissions assignées au rôle Admin');
        }

        if ($supervisorRole) {
            // Supervisor : gestion complète sauf configuration système
            $supervisorPermissions = [
                'view_appointments',
                'create_appointments',
                'edit_appointments',
                'delete_appointments',
                'manage_appointments',
                'confirm_appointments',
                'checkin_appointments',
                'reschedule_appointments',
                'cancel_appointments',
                'view_time_slots',
                'create_time_slots',
                'edit_time_slots',
                'manage_time_slots',
                'reception_checkin',
                'reception_queue',
                'reception_call_next',
                'reception_manage_waiting',
                'view_appointments_dashboard',
                'view_appointments_reports',
                'export_appointments',
                'view_appointments_analytics',
                'scan_qr_checkin',
                'mobile_appointments',
                'manage_appointment_types'
            ];
            
            $supervisorRole->givePermissionTo($supervisorPermissions);
            $this->command->info('Permissions assignées au rôle Supervisor');
        }

        if ($employeeRole) {
            // Employee : opérations de base et accueil
            $employeePermissions = [
                'view_appointments',
                'create_appointments',
                'edit_appointments',
                'confirm_appointments',
                'checkin_appointments',
                'reschedule_appointments',
                'view_time_slots',
                'reception_checkin',
                'reception_queue',
                'reception_call_next',
                'reception_manage_waiting',
                'view_appointments_dashboard',
                'scan_qr_checkin',
                'mobile_appointments'
            ];
            
            $employeeRole->givePermissionTo($employeePermissions);
            $this->command->info('Permissions assignées au rôle Employee');
        }

        // Créer des rôles spécialisés pour le module Rendez-vous/Accueil
        $this->createSpecializedRoles();
    }

    /**
     * Créer des rôles spécialisés pour le module
     */
    private function createSpecializedRoles(): void
    {
        // Rôle Agent d'Accueil
        $receptionistRole = Role::firstOrCreate(
            ['name' => 'receptionist'],
            ['guard_name' => 'web']
        );
        
        $receptionistPermissions = [
            'view_appointments',
            'checkin_appointments',
            'reception_checkin',
            'reception_queue',
            'reception_call_next',
            'reception_manage_waiting',
            'scan_qr_checkin',
            'view_appointments_dashboard'
        ];
        
        $receptionistRole->givePermissionTo($receptionistPermissions);
        $this->command->info('Rôle Agent d\'Accueil créé avec ses permissions');

        // Rôle Gestionnaire de Rendez-vous
        $appointmentManagerRole = Role::firstOrCreate(
            ['name' => 'appointment_manager'],
            ['guard_name' => 'web']
        );
        
        $appointmentManagerPermissions = [
            'view_appointments',
            'create_appointments',
            'edit_appointments',
            'manage_appointments',
            'confirm_appointments',
            'checkin_appointments',
            'reschedule_appointments',
            'cancel_appointments',
            'view_time_slots',
            'create_time_slots',
            'edit_time_slots',
            'manage_time_slots',
            'view_appointments_dashboard',
            'view_appointments_reports',
            'export_appointments',
            'view_appointments_analytics',
            'manage_appointment_types'
        ];
        
        $appointmentManagerRole->givePermissionTo($appointmentManagerPermissions);
        $this->command->info('Rôle Gestionnaire de Rendez-vous créé avec ses permissions');

        // Rôle Agent Mobile (pour l'application mobile)
        $mobileAgentRole = Role::firstOrCreate(
            ['name' => 'mobile_agent'],
            ['guard_name' => 'web']
        );
        
        $mobileAgentPermissions = [
            'view_appointments',
            'checkin_appointments',
            'scan_qr_checkin',
            'mobile_appointments',
            'reception_checkin',
            'reception_queue'
        ];
        
        $mobileAgentRole->givePermissionTo($mobileAgentPermissions);
        $this->command->info('Rôle Agent Mobile créé avec ses permissions');
    }
}
