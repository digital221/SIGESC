<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ElectionsPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Permissions pour le module Élections Consulaires
        $permissions = [
            // Permissions générales élections
            'elections.view' => 'Voir les élections',
            'elections.create' => 'Créer une élection',
            'elections.edit' => 'Modifier une élection',
            'elections.delete' => 'Supprimer une élection',
            'elections.manage' => 'Gérer les élections (activer, démarrer, terminer)',
            'elections.dashboard' => 'Accéder au dashboard des élections',
            
            // Permissions électeurs
            'voters.view' => 'Voir les électeurs',
            'voters.create' => 'Inscrire un électeur',
            'voters.edit' => 'Modifier un électeur',
            'voters.delete' => 'Supprimer un électeur',
            'voters.approve' => 'Approuver une inscription électeur',
            'voters.reject' => 'Rejeter une inscription électeur',
            'voters.assign' => 'Assigner un électeur à un bureau',
            
            // Permissions bureaux de vote
            'voting_stations.view' => 'Voir les bureaux de vote',
            'voting_stations.create' => 'Créer un bureau de vote',
            'voting_stations.edit' => 'Modifier un bureau de vote',
            'voting_stations.delete' => 'Supprimer un bureau de vote',
            'voting_stations.manage' => 'Gérer les bureaux de vote',
            
            // Permissions candidats
            'candidates.view' => 'Voir les candidats',
            'candidates.create' => 'Ajouter un candidat',
            'candidates.edit' => 'Modifier un candidat',
            'candidates.delete' => 'Supprimer un candidat',
            
            // Permissions agents électoraux
            'electoral_agents.view' => 'Voir les agents électoraux',
            'electoral_agents.create' => 'Assigner un agent électoral',
            'electoral_agents.edit' => 'Modifier un agent électoral',
            'electoral_agents.delete' => 'Supprimer un agent électoral',
            'electoral_agents.manage' => 'Gérer les agents électoraux',
            
            // Permissions vote et émargement
            'voting.record' => 'Enregistrer un vote',
            'voting.view' => 'Voir les votes',
            'voting.manage' => 'Gérer le processus de vote',
            
            // Permissions résultats
            'results.view' => 'Voir les résultats',
            'results.create' => 'Saisir des résultats',
            'results.edit' => 'Modifier des résultats',
            'results.validate' => 'Valider des résultats',
            'results.export' => 'Exporter les résultats',
            
            // Permissions incidents
            'incidents.view' => 'Voir les incidents',
            'incidents.create' => 'Signaler un incident',
            'incidents.edit' => 'Modifier un incident',
            'incidents.resolve' => 'Résoudre un incident',
            'incidents.assign' => 'Assigner un incident',
            
            // Permissions observateurs
            'observers.view' => 'Voir les observateurs',
            'observers.create' => 'Accréditer un observateur',
            'observers.edit' => 'Modifier un observateur',
            'observers.delete' => 'Supprimer un observateur',
            
            // Permissions notifications
            'election_notifications.view' => 'Voir les notifications électorales',
            'election_notifications.send' => 'Envoyer des notifications',
            'election_notifications.manage' => 'Gérer les notifications',
            
            // Permissions formation/simulation
            'training.view' => 'Voir les formations',
            'training.create' => 'Créer une formation',
            'training.manage' => 'Gérer les formations',
            'training.participate' => 'Participer aux formations',
            
            // Permissions archives
            'election_archives.view' => 'Voir les archives électorales',
            'election_archives.create' => 'Créer une archive',
            'election_archives.download' => 'Télécharger les archives',
            'election_archives.manage' => 'Gérer les archives',
            
            // Permissions cartographie
            'maps.view' => 'Voir la cartographie',
            'maps.manage' => 'Gérer la cartographie',
            
            // Permissions rapports et analytics
            'election_reports.view' => 'Voir les rapports électoraux',
            'election_reports.create' => 'Créer des rapports',
            'election_reports.export' => 'Exporter les rapports',
        ];

        // Créer les permissions
        foreach ($permissions as $name => $description) {
            Permission::firstOrCreate(
                ['name' => $name],
                ['guard_name' => 'web']
            );
        }

        echo "Permissions Élections Consulaires créées avec succès!\n";

        // Récupérer les rôles existants
        $adminRole = Role::where('name', 'admin')->first();
        $supervisorRole = Role::where('name', 'supervisor')->first();
        $employeeRole = Role::where('name', 'employee')->first();

        // Permissions pour SuperAdmin/Admin (toutes les permissions)
        if ($adminRole) {
            $adminRole->givePermissionTo(array_keys($permissions));
            echo "Toutes les permissions attribuées au rôle admin\n";
        }

        // Permissions pour Responsable Élections/Supervisor
        if ($supervisorRole) {
            $supervisorPermissions = [
                // Élections
                'elections.view', 'elections.create', 'elections.edit', 'elections.manage', 'elections.dashboard',
                // Électeurs
                'voters.view', 'voters.create', 'voters.edit', 'voters.approve', 'voters.reject', 'voters.assign',
                // Bureaux de vote
                'voting_stations.view', 'voting_stations.create', 'voting_stations.edit', 'voting_stations.manage',
                // Candidats
                'candidates.view', 'candidates.create', 'candidates.edit',
                // Agents électoraux
                'electoral_agents.view', 'electoral_agents.create', 'electoral_agents.edit', 'electoral_agents.manage',
                // Vote
                'voting.record', 'voting.view', 'voting.manage',
                // Résultats
                'results.view', 'results.create', 'results.edit', 'results.validate', 'results.export',
                // Incidents
                'incidents.view', 'incidents.create', 'incidents.edit', 'incidents.resolve', 'incidents.assign',
                // Observateurs
                'observers.view', 'observers.create', 'observers.edit',
                // Notifications
                'election_notifications.view', 'election_notifications.send', 'election_notifications.manage',
                // Formation
                'training.view', 'training.create', 'training.manage',
                // Archives
                'election_archives.view', 'election_archives.create', 'election_archives.download',
                // Cartographie
                'maps.view', 'maps.manage',
                // Rapports
                'election_reports.view', 'election_reports.create', 'election_reports.export'
            ];
            
            $supervisorRole->givePermissionTo($supervisorPermissions);
            echo "Permissions superviseur attribuées\n";
        }

        // Permissions pour Agent/Employee
        if ($employeeRole) {
            $employeePermissions = [
                // Élections (lecture seule)
                'elections.view', 'elections.dashboard',
                // Électeurs (inscription et consultation)
                'voters.view', 'voters.create', 'voters.edit',
                // Bureaux de vote (consultation)
                'voting_stations.view',
                // Candidats (consultation)
                'candidates.view',
                // Agents électoraux (consultation)
                'electoral_agents.view',
                // Vote (enregistrement)
                'voting.record', 'voting.view',
                // Résultats (consultation et saisie)
                'results.view', 'results.create',
                // Incidents (signalement)
                'incidents.view', 'incidents.create',
                // Observateurs (consultation)
                'observers.view',
                // Notifications (consultation)
                'election_notifications.view',
                // Formation (participation)
                'training.view', 'training.participate',
                // Archives (consultation)
                'election_archives.view',
                // Cartographie (consultation)
                'maps.view',
                // Rapports (consultation)
                'election_reports.view'
            ];
            
            $employeeRole->givePermissionTo($employeePermissions);
            echo "Permissions employé attribuées\n";
        }

        // Créer des rôles spécifiques aux élections si nécessaire
        $this->createElectionSpecificRoles($permissions);
    }

    private function createElectionSpecificRoles($permissions)
    {
        // Rôle Agent Inscription
        $agentInscriptionRole = Role::firstOrCreate(['name' => 'agent_inscription'], ['guard_name' => 'web']);
        $agentInscriptionPermissions = [
            'voters.view', 'voters.create', 'voters.edit',
            'voting_stations.view',
            'election_notifications.view'
        ];
        $agentInscriptionRole->syncPermissions($agentInscriptionPermissions);

        // Rôle Agent Bureau Vote
        $agentBureauRole = Role::firstOrCreate(['name' => 'agent_bureau_vote'], ['guard_name' => 'web']);
        $agentBureauPermissions = [
            'voting.record', 'voting.view',
            'results.view', 'results.create',
            'incidents.view', 'incidents.create',
            'voters.view'
        ];
        $agentBureauRole->syncPermissions($agentBureauPermissions);

        // Rôle Responsable Bureau
        $responsableBureauRole = Role::firstOrCreate(['name' => 'responsable_bureau'], ['guard_name' => 'web']);
        $responsableBureauPermissions = [
            'voting.record', 'voting.view', 'voting.manage',
            'results.view', 'results.create', 'results.validate',
            'incidents.view', 'incidents.create', 'incidents.resolve',
            'voters.view', 'electoral_agents.view'
        ];
        $responsableBureauRole->syncPermissions($responsableBureauPermissions);

        // Rôle Observateur
        $observateurRole = Role::firstOrCreate(['name' => 'observateur'], ['guard_name' => 'web']);
        $observateurPermissions = [
            'elections.view',
            'voters.view',
            'voting_stations.view',
            'results.view',
            'election_reports.view',
            'maps.view'
        ];
        $observateurRole->syncPermissions($observateurPermissions);

        echo "Rôles spécifiques aux élections créés avec succès!\n";
    }
}
