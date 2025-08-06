<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Cartes Consulaires',
                'slug' => 'cartes-consulaires',
                'code' => 'CARD',
                'description' => 'Gestion des cartes d\'identité consulaires',
                'color' => '#696cff',
                'icon' => 'bx-id-card',
                'sort_order' => 1,
            ],
            [
                'name' => 'État Civil',
                'slug' => 'etat-civil',
                'code' => 'CIVIL',
                'description' => 'Déclarations de naissance, mariage, décès et transcriptions',
                'color' => '#71dd37',
                'icon' => 'bx-file-blank',
                'sort_order' => 2,
            ],
            [
                'name' => 'Visas',
                'slug' => 'visas',
                'code' => 'VISA',
                'description' => 'Demandes et traitement des visas',
                'color' => '#ff3e1d',
                'icon' => 'bx-passport',
                'sort_order' => 3,
            ],
            [
                'name' => 'Légalisation / Notariat',
                'slug' => 'legalisation-notariat',
                'code' => 'LEGAL',
                'description' => 'Légalisation de documents et actes notariés',
                'color' => '#ffab00',
                'icon' => 'bx-certification',
                'sort_order' => 4,
            ],
            [
                'name' => 'Certificats Consulaires',
                'slug' => 'certificats-consulaires',
                'code' => 'CERT',
                'description' => 'Certificats de vie, résidence, changement d\'état civil',
                'color' => '#8592a3',
                'icon' => 'bx-award',
                'sort_order' => 5,
            ],
            [
                'name' => 'Affaires Sociales',
                'slug' => 'affaires-sociales',
                'code' => 'SOCIAL',
                'description' => 'Assistance, rapatriements, cas sociaux',
                'color' => '#03c3ec',
                'icon' => 'bx-heart',
                'sort_order' => 6,
            ],
            [
                'name' => 'Accueil / Rendez-vous',
                'slug' => 'accueil-rendez-vous',
                'code' => 'RECEPT',
                'description' => 'Gestion des rendez-vous et accueil des citoyens',
                'color' => '#233446',
                'icon' => 'bx-calendar',
                'sort_order' => 7,
            ],
            [
                'name' => 'Archives / GED',
                'slug' => 'archives-ged',
                'code' => 'ARCH',
                'description' => 'Gestion électronique des documents et archives',
                'color' => '#435971',
                'icon' => 'bx-archive',
                'sort_order' => 8,
            ],
            [
                'name' => 'Administration',
                'slug' => 'administration',
                'code' => 'ADMIN',
                'description' => 'Administration générale et supervision',
                'color' => '#5a6c7d',
                'icon' => 'bx-cog',
                'sort_order' => 9,
            ],
        ];

        foreach ($departments as $department) {
            Department::firstOrCreate(
                ['code' => $department['code']],
                $department
            );
            $this->command->info("Département créé/mis à jour: {$department['name']}");
        }
    }
}
