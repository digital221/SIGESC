<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ConsularPost;

class ConsularPostsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = [
            [
                'name' => 'Ambassade du Sénégal en France',
                'code' => 'AMB-FR',
                'type' => 'ambassade',
                'country' => 'France',
                'city' => 'Paris',
                'address' => '14 Avenue Robert Schuman, 92100 Boulogne-Billancourt',
                'phone' => '+33 1 47 05 39 45',
                'email' => 'contact@ambassade-senegal.fr',
                'website' => 'https://www.ambassade-senegal.fr',
                'primary_language' => 'fr',
                'secondary_language' => null, // France = fr uniquement
                'working_hours' => [
                    'monday' => '09:00-17:00',
                    'tuesday' => '09:00-17:00',
                    'wednesday' => '09:00-17:00',
                    'thursday' => '09:00-17:00',
                    'friday' => '09:00-16:00',
                    'saturday' => 'closed',
                    'sunday' => 'closed'
                ],
                'timezone' => 'Europe/Paris',
            ],
            [
                'name' => 'Consulat Général du Sénégal à New York',
                'code' => 'CGS-NYC',
                'type' => 'consulat',
                'country' => 'United States',
                'city' => 'New York',
                'address' => '238 East 68th Street, New York, NY 10065',
                'phone' => '+1 212 517 9030',
                'email' => 'consulat.newyork@diplomatie.gouv.sn',
                'website' => 'https://www.consulat-senegal-newyork.org',
                'primary_language' => 'fr',
                'secondary_language' => 'en', // Bilingue
                'working_hours' => [
                    'monday' => '09:00-17:00',
                    'tuesday' => '09:00-17:00',
                    'wednesday' => '09:00-17:00',
                    'thursday' => '09:00-17:00',
                    'friday' => '09:00-16:00',
                    'saturday' => 'closed',
                    'sunday' => 'closed'
                ],
                'timezone' => 'America/New_York',
            ],
            [
                'name' => 'Consulat Général du Sénégal à Madrid',
                'code' => 'CGS-MAD',
                'type' => 'consulat',
                'country' => 'Spain',
                'city' => 'Madrid',
                'address' => 'Calle de Claudio Coello, 91, 28006 Madrid',
                'phone' => '+34 91 411 94 77',
                'email' => 'consulat.madrid@diplomatie.gouv.sn',
                'website' => 'https://www.consulat-senegal-madrid.es',
                'primary_language' => 'fr',
                'secondary_language' => 'es', // Bilingue
                'working_hours' => [
                    'monday' => '09:00-17:00',
                    'tuesday' => '09:00-17:00',
                    'wednesday' => '09:00-17:00',
                    'thursday' => '09:00-17:00',
                    'friday' => '09:00-15:00',
                    'saturday' => 'closed',
                    'sunday' => 'closed'
                ],
                'timezone' => 'Europe/Madrid',
            ],
            [
                'name' => 'Consulat Général du Sénégal à Londres',
                'code' => 'CGS-LON',
                'type' => 'consulat',
                'country' => 'United Kingdom',
                'city' => 'London',
                'address' => '39 Marloes Road, Kensington, London W8 6LA',
                'phone' => '+44 20 7938 4048',
                'email' => 'consulat.londres@diplomatie.gouv.sn',
                'website' => 'https://www.consulat-senegal-london.co.uk',
                'primary_language' => 'fr',
                'secondary_language' => 'en', // Bilingue
                'working_hours' => [
                    'monday' => '09:30-17:00',
                    'tuesday' => '09:30-17:00',
                    'wednesday' => '09:30-17:00',
                    'thursday' => '09:30-17:00',
                    'friday' => '09:30-16:00',
                    'saturday' => 'closed',
                    'sunday' => 'closed'
                ],
                'timezone' => 'Europe/London',
            ],
        ];

        foreach ($posts as $post) {
            ConsularPost::firstOrCreate(
                ['code' => $post['code']],
                $post
            );
            $this->command->info("Poste consulaire créé/mis à jour: {$post['name']}");
        }
    }
}
