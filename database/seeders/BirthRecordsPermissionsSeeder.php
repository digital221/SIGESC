<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class BirthRecordsPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds for Birth Records module permissions.
     */
    public function run(): void
    {
        // Créer les permissions pour le module Birth Records
        $permissions = [
            // Permissions de base CRUD
            'view_birth_records' => 'Voir les actes de naissance',
            'create_birth_records' => 'Créer des actes de naissance',
            'edit_birth_records' => 'Modifier les actes de naissance',
            'delete_birth_records' => 'Supprimer les actes de naissance',
            
            // Permissions de workflow
            'validate_birth_records' => 'Valider les actes de naissance',
            'reject_birth_records' => 'Rejeter les actes de naissance',
            'approve_birth_records' => 'Approuver définitivement les actes',
            
            // Permissions d\'import/export
            'import_birth_records' => 'Importer des actes de naissance',
            'export_birth_records' => 'Exporter des actes de naissance',
            'bulk_import_birth_records' => 'Import en masse des actes',
            'ocr_import_birth_records' => 'Import OCR depuis PDF',
            
            // Permissions de génération
            'generate_birth_record_pdf' => 'Générer PDF officiel',
            'generate_birth_record_qr' => 'Générer QR code de vérification',
            'print_birth_records' => 'Imprimer les actes de naissance',
            
            // Permissions de recherche et statistiques
            'search_birth_records' => 'Rechercher dans les actes',
            'view_birth_records_statistics' => 'Voir les statistiques',
            'view_birth_records_dashboard' => 'Accéder au dashboard',
            'advanced_search_birth_records' => 'Recherche avancée',
            
            // Permissions d\'audit et maintenance
            'audit_birth_records' => 'Auditer les actes de naissance',
            'maintain_birth_records' => 'Maintenance du système',
            'manage_registry_numbers' => 'Gérer les numéros de registre',
            'fix_birth_records_duplicates' => 'Corriger les doublons',
            
            // Permissions de signature électronique
            'sign_birth_records' => 'Signer électroniquement',
            'verify_birth_record_signatures' => 'Vérifier les signatures',
            'manage_birth_record_certificates' => 'Gérer les certificats',
            
            // Permissions spéciales
            'access_historical_records' => 'Accès aux registres historiques',
            'transcribe_paper_records' => 'Transcrire les registres papier',
            'quality_control_birth_records' => 'Contrôle qualité',
            'supervise_birth_records' => 'Superviser le module'
        ];

        // Créer les permissions
        foreach ($permissions as $name => $description) {
            Permission::firstOrCreate(
                ['name' => $name],
                ['guard_name' => 'web']
            );
        }

        // Assigner les permissions aux rôles existants
        $this->assignPermissionsToRoles();

        $this->command->info('✅ Permissions du module Birth Records créées avec succès.');
    }

    /**
     * Assign permissions to existing roles
     */
    private function assignPermissionsToRoles(): void
    {
        // Permissions pour Super Admin (toutes)
        $superAdmin = Role::where('name', 'super-admin')->first();
        if ($superAdmin) {
            $superAdmin->givePermissionTo(Permission::where('name', 'like', '%birth_records%')->get());
            $superAdmin->givePermissionTo([
                'access_historical_records',
                'transcribe_paper_records',
                'quality_control_birth_records',
                'supervise_birth_records'
            ]);
        }

        // Permissions pour Admin
        $admin = Role::where('name', 'admin')->first();
        if ($admin) {
            $admin->givePermissionTo([
                'view_birth_records',
                'create_birth_records',
                'edit_birth_records',
                'delete_birth_records',
                'validate_birth_records',
                'approve_birth_records',
                'import_birth_records',
                'export_birth_records',
                'bulk_import_birth_records',
                'ocr_import_birth_records',
                'generate_birth_record_pdf',
                'generate_birth_record_qr',
                'print_birth_records',
                'search_birth_records',
                'view_birth_records_statistics',
                'view_birth_records_dashboard',
                'advanced_search_birth_records',
                'audit_birth_records',
                'sign_birth_records',
                'verify_birth_record_signatures',
                'access_historical_records',
                'transcribe_paper_records',
                'quality_control_birth_records',
                'supervise_birth_records'
            ]);
        }

        // Permissions pour Supervisor
        $supervisor = Role::where('name', 'supervisor')->first();
        if ($supervisor) {
            $supervisor->givePermissionTo([
                'view_birth_records',
                'create_birth_records',
                'edit_birth_records',
                'validate_birth_records',
                'approve_birth_records',
                'import_birth_records',
                'export_birth_records',
                'ocr_import_birth_records',
                'generate_birth_record_pdf',
                'generate_birth_record_qr',
                'print_birth_records',
                'search_birth_records',
                'view_birth_records_statistics',
                'view_birth_records_dashboard',
                'advanced_search_birth_records',
                'sign_birth_records',
                'verify_birth_record_signatures',
                'access_historical_records',
                'transcribe_paper_records',
                'quality_control_birth_records'
            ]);
        }

        // Permissions pour Employee
        $employee = Role::where('name', 'employee')->first();
        if ($employee) {
            $employee->givePermissionTo([
                'view_birth_records',
                'create_birth_records',
                'edit_birth_records',
                'import_birth_records',
                'export_birth_records',
                'ocr_import_birth_records',
                'generate_birth_record_pdf',
                'print_birth_records',
                'search_birth_records',
                'view_birth_records_statistics',
                'view_birth_records_dashboard',
                'transcribe_paper_records'
            ]);
        }

        // Permissions pour Agent (rôle de base)
        $agent = Role::where('name', 'agent')->first();
        if ($agent) {
            $agent->givePermissionTo([
                'view_birth_records',
                'create_birth_records',
                'search_birth_records',
                'transcribe_paper_records'
            ]);
        }

        // Permissions pour Archiviste (rôle spécialisé)
        $archiviste = Role::firstOrCreate(['name' => 'archiviste'], ['guard_name' => 'web']);
        $archiviste->givePermissionTo([
            'view_birth_records',
            'create_birth_records',
            'edit_birth_records',
            'import_birth_records',
            'export_birth_records',
            'bulk_import_birth_records',
            'ocr_import_birth_records',
            'search_birth_records',
            'advanced_search_birth_records',
            'view_birth_records_statistics',
            'access_historical_records',
            'transcribe_paper_records',
            'quality_control_birth_records'
        ]);

        // Permissions pour Validateur (rôle spécialisé)
        $validateur = Role::firstOrCreate(['name' => 'validateur'], ['guard_name' => 'web']);
        $validateur->givePermissionTo([
            'view_birth_records',
            'validate_birth_records',
            'reject_birth_records',
            'approve_birth_records',
            'generate_birth_record_pdf',
            'generate_birth_record_qr',
            'sign_birth_records',
            'verify_birth_record_signatures',
            'quality_control_birth_records',
            'search_birth_records',
            'view_birth_records_statistics'
        ]);

        $this->command->info('✅ Permissions assignées aux rôles avec succès.');
    }
}
