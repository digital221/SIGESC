<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;

class DocumentManagementPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer les permissions pour la GED
        $permissions = [
            // Permissions de base
            'view documents' => 'Consulter les documents',
            'create documents' => 'Créer des documents',
            'edit documents' => 'Modifier les documents',
            'delete documents' => 'Supprimer les documents',
            'manage documents' => 'Gérer les documents (workflow)',
            
            // Permissions avancées
            'approve documents' => 'Approuver les documents',
            'reject documents' => 'Rejeter les documents',
            'publish documents' => 'Publier les documents',
            'archive documents' => 'Archiver les documents',
            'restore documents' => 'Restaurer les documents',
            
            // Permissions de sécurité
            'view confidential documents' => 'Consulter les documents confidentiels',
            'download confidential documents' => 'Télécharger les documents confidentiels',
            'share confidential documents' => 'Partager les documents confidentiels',
            
            // Permissions de partage et collaboration
            'share documents' => 'Partager les documents',
            'comment documents' => 'Commenter les documents',
            'version documents' => 'Gérer les versions des documents',
            
            // Permissions d\'administration
            'manage document categories' => 'Gérer les catégories de documents',
            'manage document templates' => 'Gérer les modèles de documents',
            'view document analytics' => 'Consulter les analytics des documents',
            'export documents' => 'Exporter les documents',
            
            // Permissions de recherche et indexation
            'advanced search documents' => 'Recherche avancée dans les documents',
            'bulk operations documents' => 'Opérations en lot sur les documents',
            
            // Permissions de workflow
            'assign documents' => 'Assigner des documents',
            'review documents' => 'Réviser les documents',
            'validate documents' => 'Valider les documents',
            
            // Permissions d\'audit
            'view document logs' => 'Consulter les logs d\'accès aux documents',
            'view document reports' => 'Consulter les rapports de documents'
        ];

        // Créer les permissions
        foreach ($permissions as $name => $description) {
            Permission::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web']
            );
        }

        // Assigner les permissions aux rôles existants
        $this->assignPermissionsToRoles();

        $this->command->info('Permissions GED créées et assignées avec succès.');
    }

    /**
     * Assigner les permissions aux rôles
     */
    private function assignPermissionsToRoles()
    {
        // Permissions pour Admin
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminPermissions = [
                'view documents',
                'create documents',
                'edit documents',
                'delete documents',
                'manage documents',
                'approve documents',
                'reject documents',
                'publish documents',
                'archive documents',
                'restore documents',
                'view confidential documents',
                'download confidential documents',
                'share confidential documents',
                'share documents',
                'comment documents',
                'version documents',
                'manage document categories',
                'manage document templates',
                'view document analytics',
                'export documents',
                'advanced search documents',
                'bulk operations documents',
                'assign documents',
                'review documents',
                'validate documents',
                'view document logs',
                'view document reports'
            ];
            
            $adminRole->syncPermissions($adminPermissions);
        }

        // Permissions pour Supervisor
        $supervisorRole = Role::where('name', 'supervisor')->first();
        if ($supervisorRole) {
            $supervisorPermissions = [
                'view documents',
                'create documents',
                'edit documents',
                'manage documents',
                'approve documents',
                'reject documents',
                'publish documents',
                'archive documents',
                'view confidential documents',
                'download confidential documents',
                'share documents',
                'comment documents',
                'version documents',
                'view document analytics',
                'export documents',
                'advanced search documents',
                'assign documents',
                'review documents',
                'validate documents',
                'view document logs',
                'view document reports'
            ];
            
            $supervisorRole->syncPermissions(array_merge(
                $supervisorRole->permissions->pluck('name')->toArray(),
                $supervisorPermissions
            ));
        }

        // Permissions pour Employee
        $employeeRole = Role::where('name', 'employee')->first();
        if ($employeeRole) {
            $employeePermissions = [
                'view documents',
                'create documents',
                'edit documents',
                'share documents',
                'comment documents',
                'export documents',
                'advanced search documents'
            ];
            
            $employeeRole->syncPermissions(array_merge(
                $employeeRole->permissions->pluck('name')->toArray(),
                $employeePermissions
            ));
        }

        // Permissions pour Document Manager (nouveau rôle spécialisé)
        $documentManagerRole = Role::firstOrCreate(
            ['name' => 'document_manager', 'guard_name' => 'web']
        );
        
        $documentManagerPermissions = [
            'view documents',
            'create documents',
            'edit documents',
            'delete documents',
            'manage documents',
            'approve documents',
            'reject documents',
            'publish documents',
            'archive documents',
            'restore documents',
            'share documents',
            'comment documents',
            'version documents',
            'manage document categories',
            'manage document templates',
            'view document analytics',
            'export documents',
            'advanced search documents',
            'bulk operations documents',
            'assign documents',
            'review documents',
            'validate documents',
            'view document logs'
        ];
        
        $documentManagerRole->syncPermissions($documentManagerPermissions);

        // Permissions pour Archivist (nouveau rôle spécialisé)
        $archivistRole = Role::firstOrCreate(
            ['name' => 'archivist', 'guard_name' => 'web']
        );
        
        $archivistPermissions = [
            'view documents',
            'create documents',
            'edit documents',
            'archive documents',
            'restore documents',
            'view confidential documents',
            'share documents',
            'comment documents',
            'version documents',
            'view document analytics',
            'export documents',
            'advanced search documents',
            'view document logs',
            'view document reports'
        ];
        
        $archivistRole->syncPermissions($archivistPermissions);

        // Permissions pour Guest (lecture seule)
        $guestRole = Role::firstOrCreate(
            ['name' => 'guest', 'guard_name' => 'web']
        );
        
        $guestPermissions = [
            'view documents',
            'comment documents',
            'export documents'
        ];
        
        $guestRole->syncPermissions($guestPermissions);
    }
}
