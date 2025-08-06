<?php

namespace App\Services;

use App\Models\ConsularPost;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class TranslationService
{
    /**
     * Get translation for a key in the specified language
     */
    public function get(string $key, string $language = 'fr', ?int $consularPostId = null, array $parameters = []): string
    {
        $cacheKey = "translation.{$key}.{$language}";
        
        $translation = Cache::remember($cacheKey, 3600, function () use ($key, $language) {
            return DB::table('translations')
                ->where('key', $key)
                ->where('language_code', $language)
                ->value('value');
        });

        // Fallback to French if translation not found
        if (!$translation && $language !== 'fr') {
            $translation = $this->get($key, 'fr', null, $parameters);
        }

        // If still no translation, return the key
        if (!$translation) {
            $translation = $key;
        }

        // Replace parameters in translation
        foreach ($parameters as $param => $value) {
            $translation = str_replace(":{$param}", $value, $translation);
        }

        return $translation;
    }

    /**
     * Set translation for a key
     */
    public function set(string $key, string $value, string $language = 'fr', ?int $consularPostId = null, string $group = 'general'): void
    {
        DB::table('translations')->updateOrInsert(
            [
                'key' => $key,
                'language_code' => $language,
            ],
            [
                'value' => $value,
                'group' => $group,
                'namespace' => 'sigesc',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        // Clear cache
        $cacheKey = "translation.{$key}.{$language}";
        Cache::forget($cacheKey);
    }

    /**
     * Get all translations for a group
     */
    public function getGroup(string $group, string $language = 'fr', ?int $consularPostId = null): array
    {
        return DB::table('translations')
            ->where('group', $group)
            ->where('language_code', $language)
            ->pluck('value', 'key')
            ->toArray();
    }

    /**
     * Get bilingual document content based on consular post
     */
    public function getBilingualContent(string $key, ConsularPost $post, array $parameters = []): array
    {
        $content = [
            'primary' => $this->get($key, $post->primary_language, null, $parameters),
        ];

        if ($post->secondary_language && $post->country !== 'France') {
            $content['secondary'] = $this->get($key, $post->secondary_language, null, $parameters);
        }

        return $content;
    }

    /**
     * Seed default translations for SIGESC modules
     */
    public function seedDefaultTranslations(): void
    {
        $defaultTranslations = [
            // Common terms
            'common.save' => 'Enregistrer',
            'common.cancel' => 'Annuler',
            'common.delete' => 'Supprimer',
            'common.edit' => 'Modifier',
            'common.view' => 'Voir',
            'common.create' => 'Créer',
            'common.update' => 'Mettre à jour',
            'common.search' => 'Rechercher',
            'common.filter' => 'Filtrer',
            'common.export' => 'Exporter',
            'common.print' => 'Imprimer',
            'common.status' => 'Statut',
            'common.date' => 'Date',
            'common.actions' => 'Actions',
            
            // Modules
            'modules.consular_cards' => 'Cartes Consulaires',
            'modules.civil_status' => 'État Civil',
            'modules.visas' => 'Visas',
            'modules.legalization' => 'Légalisation / Notariat',
            'modules.certificates' => 'Certificats Consulaires',
            'modules.social_affairs' => 'Affaires Sociales',
            'modules.appointments' => 'Rendez-vous',
            'modules.archives' => 'Archives / GED',
            
            // Status
            'status.draft' => 'Brouillon',
            'status.submitted' => 'Soumis',
            'status.pending' => 'En attente',
            'status.approved' => 'Approuvé',
            'status.rejected' => 'Rejeté',
            'status.completed' => 'Terminé',
            'status.cancelled' => 'Annulé',
            
            // Notifications
            'notifications.card_validated' => 'Votre carte consulaire a été validée',
            'notifications.appointment_reminder' => 'Rappel: Vous avez un rendez-vous :time',
            'notifications.document_ready' => 'Votre document est prêt pour retrait',
        ];

        foreach ($defaultTranslations as $key => $value) {
            $this->set($key, $value, 'fr', null, 'sigesc');
        }

        // English translations for bilingual posts
        $englishTranslations = [
            'common.save' => 'Save',
            'common.cancel' => 'Cancel',
            'common.delete' => 'Delete',
            'common.edit' => 'Edit',
            'common.view' => 'View',
            'common.create' => 'Create',
            'common.update' => 'Update',
            'common.search' => 'Search',
            'common.filter' => 'Filter',
            'common.export' => 'Export',
            'common.print' => 'Print',
            'common.status' => 'Status',
            'common.date' => 'Date',
            'common.actions' => 'Actions',
            
            'modules.consular_cards' => 'Consular Cards',
            'modules.civil_status' => 'Civil Status',
            'modules.visas' => 'Visas',
            'modules.legalization' => 'Legalization / Notary',
            'modules.certificates' => 'Consular Certificates',
            'modules.social_affairs' => 'Social Affairs',
            'modules.appointments' => 'Appointments',
            'modules.archives' => 'Archives / EDM',
            
            'status.draft' => 'Draft',
            'status.submitted' => 'Submitted',
            'status.pending' => 'Pending',
            'status.approved' => 'Approved',
            'status.rejected' => 'Rejected',
            'status.completed' => 'Completed',
            'status.cancelled' => 'Cancelled',
            
            'notifications.card_validated' => 'Your consular card has been validated',
            'notifications.appointment_reminder' => 'Reminder: You have an appointment at :time',
            'notifications.document_ready' => 'Your document is ready for pickup',
        ];

        foreach ($englishTranslations as $key => $value) {
            $this->set($key, $value, 'en', null, 'sigesc');
        }
    }

    /**
     * Clear all translation cache
     */
    public function clearCache(): void
    {
        Cache::flush(); // For simplicity, flush all cache
    }
}
