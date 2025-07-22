<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
// use App\Models\Consulate; // Removed
use App\Models\Citizen;
use App\Models\ConsularCard;
use App\Models\User;
use App\Models\ActivityLog;
use Carbon\Carbon;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Créer un utilisateur admin
        $admin = User::firstOrCreate([
            'email' => 'admin@senid.sn'
        ], [
            'name' => 'Administrateur SENID',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);

        // Créer des consulats
        $consulates = [
            [
                'name' => 'Consulat Général du Sénégal à Paris',
                'code' => 'CGSPARIS',
                'country' => 'France',
                'country_code' => 'FR',
                'city' => 'Paris',
                'address' => '14 Avenue Robert Schuman, 92100 Boulogne-Billancourt',
                'phone' => '+33 1 47 05 39 45',
                'email' => 'consulat.paris@senegal.fr',
                'website' => 'https://consulat-senegal-paris.fr',
                'jurisdiction' => 'France, Belgique, Pays-Bas, Luxembourg',
                'is_active' => true,
            ],
            [
                'name' => 'Consulat du Sénégal à New York',
                'code' => 'CSNY',
                'country' => 'États-Unis',
                'country_code' => 'US',
                'city' => 'New York',
                'address' => '238 East 68th Street, New York, NY 10065',
                'phone' => '+1 212 517 9030',
                'email' => 'consulat.newyork@senegal.us',
                'website' => 'https://consulat-senegal-ny.us',
                'jurisdiction' => 'États-Unis Nord-Est',
                'is_active' => true,
            ],
            [
                'name' => 'Consulat du Sénégal à Madrid',
                'code' => 'CSMADRID',
                'country' => 'Espagne',
                'country_code' => 'ES',
                'city' => 'Madrid',
                'address' => 'Calle de Claudio Coello, 91, 28006 Madrid',
                'phone' => '+34 91 431 24 84',
                'email' => 'consulat.madrid@senegal.es',
                'website' => 'https://consulat-senegal-madrid.es',
                'jurisdiction' => 'Espagne, Portugal',
                'is_active' => true,
            ],
            [
                'name' => 'Consulat du Sénégal à Rome',
                'code' => 'CSROME',
                'country' => 'Italie',
                'country_code' => 'IT',
                'city' => 'Rome',
                'address' => 'Via Giulia, 66, 00186 Roma',
                'phone' => '+39 06 687 2588',
                'email' => 'consulat.rome@senegal.it',
                'website' => 'https://consulat-senegal-rome.it',
                'jurisdiction' => 'Italie, Malte',
                'is_active' => true,
            ],
            [
                'name' => 'Consulat du Sénégal à Casablanca',
                'code' => 'CSCASA',
                'country' => 'Maroc',
                'country_code' => 'MA',
                'city' => 'Casablanca',
                'address' => 'Boulevard Zerktouni, Casablanca',
                'phone' => '+212 522 26 49 96',
                'email' => 'consulat.casablanca@senegal.ma',
                'website' => 'https://consulat-senegal-casa.ma',
                'jurisdiction' => 'Maroc',
                'is_active' => true,
            ],
        ];

        foreach ($consulates as $consulateData) {
            // Consulate model removed - creating dummy consulate object
            $consulate = (object) array_merge($consulateData, ['id' => 1, 'created_at' => now()]);

            // Créer des citoyens pour chaque consulat
            $citizensCount = rand(15, 35);
            for ($i = 0; $i < $citizensCount; $i++) {
                $citizen = Citizen::factory()->create([
                    'consulate_id' => $consulate->id,
                ]);

                // Créer des cartes consulaires pour certains citoyens
                if (rand(1, 100) <= 70) { // 70% de chance d'avoir une carte
                    $cardNumber = $consulate->code . '/' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT) . '/' . date('Y');

                    $statuses = ['pending', 'approved', 'printed', 'delivered'];
                    $status = $statuses[array_rand($statuses)];

                    $issueDate = Carbon::now()->subDays(rand(1, 365));
                    $expiryDate = $issueDate->copy()->addYears(5);

                    $card = ConsularCard::create([
                        'citizen_id' => $citizen->id,
                        'consulate_id' => $consulate->id,
                        'card_number' => $cardNumber,
                        'issue_date' => $issueDate,
                        'expiry_date' => $expiryDate,
                        'status' => $status,
                        'is_active' => true,
                        'approved_at' => $status !== 'pending' ? $issueDate->copy()->addDays(rand(1, 7)) : null,
                        'printed_at' => in_array($status, ['printed', 'delivered']) ? $issueDate->copy()->addDays(rand(8, 14)) : null,
                        'delivered_at' => $status === 'delivered' ? $issueDate->copy()->addDays(rand(15, 30)) : null,
                    ]);

                    // Créer des logs d'activité
                    ActivityLog::create([
                        'action' => 'create',
                        'model_type' => ConsularCard::class,
                        'model_id' => $card->id,
                        'description' => 'Nouvelle demande de carte consulaire',
                        'consulate_id' => $consulate->id,
                        'user_id' => $admin->id,
                        'created_at' => $issueDate,
                    ]);

                    if ($status !== 'pending') {
                        ActivityLog::create([
                            'action' => 'update',
                            'model_type' => ConsularCard::class,
                            'model_id' => $card->id,
                            'description' => 'Carte consulaire approuvée',
                            'consulate_id' => $consulate->id,
                            'user_id' => $admin->id,
                            'created_at' => $card->approved_at,
                        ]);
                    }
                }
            }

            // Log de création du consulat
            ActivityLog::create([
                'action' => 'create',
                'model_type' => 'Consulate',
                'model_id' => $consulate->id,
                'description' => 'Consulat créé: ' . $consulate->name,
                'consulate_id' => $consulate->id,
                'user_id' => $admin->id,
                'created_at' => $consulate->created_at,
            ]);
        }

        // Créer quelques activités récentes
        $recentActivities = [
            'Nouveau citoyen enregistré au consulat de Paris',
            'Carte consulaire approuvée pour un citoyen de New York',
            'Mise à jour des informations du consulat de Madrid',
            'Impression de 5 cartes consulaires à Rome',
            'Livraison de cartes consulaires à Casablanca',
        ];

        foreach ($recentActivities as $index => $description) {
            ActivityLog::create([
                'action' => 'create',
                'model_type' => 'System',
                'model_id' => 1, // ID système générique
                'description' => $description,
                'consulate_id' => 1, // Default consulate ID
                'user_id' => $admin->id,
                'created_at' => now()->subMinutes(rand(5, 120)),
            ]);
        }

        $this->command->info('Données de démonstration créées avec succès !');
        $this->command->info('Utilisateur admin: admin@senid.sn / password');
        $this->command->info('Consulats créés: ' . count($consulates));
        $this->command->info('Citoyens créés: ' . Citizen::count());
        $this->command->info('Cartes consulaires créées: ' . ConsularCard::count());
    }
}
