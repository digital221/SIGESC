<?php

namespace Database\Seeders;

use App\Models\NotificationTemplate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NotificationTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            // Citoyens
            [
                'channel' => 'email',
                'type' => 'citizen_created',
                'name' => 'Nouveau citoyen enregistré',
                'subject' => 'Bienvenue {{ first_name }} ! Votre inscription SENID est confirmée',
                'content' => "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;'>
                    <div style='text-align: center; margin-bottom: 20px;'>
                        <img src='{{ logo_url }}' alt='SENID Logo' style='max-width: 200px;'>
                    </div>
                    <h2 style='color: #2c3e50; margin-bottom: 20px;'>Bienvenue sur SENID !</h2>
                    <p style='color: #34495e; line-height: 1.6;'>Cher(e) <strong>{{ first_name }} {{ last_name }}</strong>,</p>
                    <p style='color: #34495e; line-height: 1.6;'>Nous sommes ravis de vous accueillir sur notre plateforme de gestion consulaire. Votre inscription a été enregistrée avec succès.</p>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Vos informations d'identification :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            <li style='margin: 10px 0;'><strong>Code citoyen :</strong> {{ citizen_code }}</li>
                            <li style='margin: 10px 0;'><strong>Consulat :</strong> {{ consulate }}</li>
                            <li style='margin: 10px 0;'><strong>Date d'inscription :</strong> {{ registration_date }}</li>
                        </ul>
                    </div>
                    <p style='color: #34495e; line-height: 1.6;'>Vous pouvez dès maintenant accéder à tous nos services consulaires en ligne.</p>
                    <div style='margin: 30px 0; text-align: center;'>
                        <a href='{{ login_url }}' style='background-color: #3498db; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block;'>Accéder à mon espace</a>
                    </div>
                    <p style='color: #7f8c8d; font-size: 0.9em;'>Pour toute question, n'hésitez pas à contacter notre service client : {{ support_email }}</p>
                    <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                    <p style='color: #7f8c8d; font-size: 0.8em; text-align: center;'>Ce message est généré automatiquement, merci de ne pas y répondre.</p>
                </div>",
                'enabled' => true,
            ],
            [
                'channel' => 'email',
                'type' => 'citizen_updated',
                'name' => 'Modification des informations citoyen',
                'subject' => 'Mise à jour de vos informations SENID',
                'content' => "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;'>
                    <div style='text-align: center; margin-bottom: 20px;'>
                        <img src='{{ logo_url }}' alt='SENID Logo' style='max-width: 200px;'>
                    </div>
                    <h2 style='color: #2c3e50; margin-bottom: 20px;'>Mise à jour de vos informations</h2>
                    <p style='color: #34495e; line-height: 1.6;'>Cher(e) <strong>{{ first_name }} {{ last_name }}</strong>,</p>
                    <p style='color: #34495e; line-height: 1.6;'>Nous confirmons la mise à jour de vos informations personnelles dans notre système.</p>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Détails de la mise à jour :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            <li style='margin: 10px 0;'><strong>Code citoyen :</strong> {{ citizen_code }}</li>
                            <li style='margin: 10px 0;'><strong>Consulat :</strong> {{ consulate }}</li>
                            <li style='margin: 10px 0;'><strong>Date de modification :</strong> {{ update_date }}</li>
                            <li style='margin: 10px 0;'><strong>Informations modifiées :</strong> {{ modified_fields }}</li>
                        </ul>
                    </div>
                    <p style='color: #34495e; line-height: 1.6;'>Si vous n'êtes pas à l'origine de ces modifications, veuillez contacter immédiatement notre service client.</p>
                    <div style='margin: 30px 0; text-align: center;'>
                        <a href='{{ profile_url }}' style='background-color: #3498db; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block;'>Vérifier mes informations</a>
                    </div>
                    <p style='color: #7f8c8d; font-size: 0.9em;'>Pour toute question, contactez-nous : {{ support_email }}</p>
                    <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                    <p style='color: #7f8c8d; font-size: 0.8em; text-align: center;'>Ce message est généré automatiquement, merci de ne pas y répondre.</p>
                </div>",
                'enabled' => true,
            ],
            [
                'channel' => 'email',
                'type' => 'citizen_deleted',
                'name' => 'Suppression de citoyen',
                'subject' => 'Confirmation de suppression de votre compte SENID',
                'content' => "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;'>
                    <div style='text-align: center; margin-bottom: 20px;'>
                        <img src='{{ logo_url }}' alt='SENID Logo' style='max-width: 200px;'>
                    </div>
                    <h2 style='color: #2c3e50; margin-bottom: 20px;'>Suppression de votre compte</h2>
                    <p style='color: #34495e; line-height: 1.6;'>Cher(e) <strong>{{ first_name }} {{ last_name }}</strong>,</p>
                    <p style='color: #34495e; line-height: 1.6;'>Nous confirmons la suppression de votre compte citoyen dans notre système.</p>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Détails de la suppression :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            <li style='margin: 10px 0;'><strong>Code citoyen :</strong> {{ citizen_code }}</li>
                            <li style='margin: 10px 0;'><strong>Consulat :</strong> {{ consulate }}</li>
                            <li style='margin: 10px 0;'><strong>Date de suppression :</strong> {{ deletion_date }}</li>
                        </ul>
                    </div>
                    <p style='color: #34495e; line-height: 1.6;'>Si vous n'êtes pas à l'origine de cette suppression ou si vous souhaitez réactiver votre compte, veuillez contacter immédiatement notre service client.</p>
                    <div style='margin: 30px 0; text-align: center;'>
                        <a href='{{ contact_url }}' style='background-color: #3498db; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block;'>Contacter le support</a>
                    </div>
                    <p style='color: #7f8c8d; font-size: 0.9em;'>Pour toute question, contactez-nous : {{ support_email }}</p>
                    <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                    <p style='color: #7f8c8d; font-size: 0.8em; text-align: center;'>Ce message est généré automatiquement, merci de ne pas y répondre.</p>
                </div>",
                'enabled' => true,
            ],

            // Utilisateurs
            [
                'channel' => 'email',
                'type' => 'user_created',
                'name' => 'Création de compte utilisateur',
                'subject' => 'Bienvenue sur SENID - Vos identifiants de connexion',
                'content' => "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;'>
                    <div style='text-align: center; margin-bottom: 20px;'>
                        <img src='{{ logo_url }}' alt='SENID Logo' style='max-width: 200px;'>
                    </div>
                    <h2 style='color: #2c3e50; margin-bottom: 20px;'>Bienvenue sur SENID !</h2>
                    <p style='color: #34495e; line-height: 1.6;'>Cher(e) <strong>{{ nom }}</strong>,</p>
                    <p style='color: #34495e; line-height: 1.6;'>Votre compte utilisateur a été créé avec succès. Voici vos identifiants de connexion :</p>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Vos identifiants :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            <li style='margin: 10px 0;'><strong>Email :</strong> {{ email }}</li>
                            <li style='margin: 10px 0;'><strong>Mot de passe temporaire :</strong> {{ password }}</li>
                        </ul>
                    </div>
                    <p style='color: #e74c3c; font-weight: bold;'>Pour des raisons de sécurité, nous vous recommandons de changer votre mot de passe dès votre première connexion.</p>
                    <div style='margin: 30px 0; text-align: center;'>
                        <a href='{{ login_url }}' style='background-color: #3498db; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block;'>Se connecter</a>
                    </div>
                    <p style='color: #7f8c8d; font-size: 0.9em;'>Pour toute question, contactez-nous : {{ support_email }}</p>
                    <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                    <p style='color: #7f8c8d; font-size: 0.8em; text-align: center;'>Ce message est généré automatiquement, merci de ne pas y répondre.</p>
                </div>",
                'enabled' => true,
            ],
            [
                'channel' => 'email',
                'type' => 'password_reset',
                'name' => 'Réinitialisation du mot de passe',
                'subject' => 'Réinitialisation de votre mot de passe SENID',
                'content' => "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;'>
                    <div style='text-align: center; margin-bottom: 20px;'>
                        <img src='{{ logo_url }}' alt='SENID Logo' style='max-width: 200px;'>
                    </div>
                    <h2 style='color: #2c3e50; margin-bottom: 20px;'>Réinitialisation de votre mot de passe</h2>
                    <p style='color: #34495e; line-height: 1.6;'>Cher(e) <strong>{{ nom }}</strong>,</p>
                    <p style='color: #34495e; line-height: 1.6;'>Nous avons reçu une demande de réinitialisation de votre mot de passe.</p>
                    <div style='margin: 30px 0; text-align: center;'>
                        <a href='{{ reset_link }}' style='background-color: #3498db; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block;'>Réinitialiser mon mot de passe</a>
                    </div>
                    <p style='color: #34495e; line-height: 1.6;'>Ce lien expirera dans 60 minutes.</p>
                    <p style='color: #e74c3c; font-weight: bold;'>Si vous n'êtes pas à l'origine de cette demande, veuillez ignorer cet email ou contacter notre support.</p>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Pour votre sécurité :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            <li style='margin: 10px 0;'>Ne partagez jamais votre mot de passe</li>
                            <li style='margin: 10px 0;'>Utilisez un mot de passe fort et unique</li>
                            <li style='margin: 10px 0;'>Activez l'authentification à deux facteurs si disponible</li>
                        </ul>
                    </div>
                    <p style='color: #7f8c8d; font-size: 0.9em;'>Pour toute question, contactez-nous : {{ support_email }}</p>
                    <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                    <p style='color: #7f8c8d; font-size: 0.8em; text-align: center;'>Ce message est généré automatiquement, merci de ne pas y répondre.</p>
                </div>",
                'enabled' => true,
            ],

            // Cartes consulaires
            [
                'channel' => 'email',
                'type' => 'card_created',
                'name' => 'Nouvelle carte consulaire',
                'subject' => 'Votre nouvelle carte consulaire SENID est prête',
                'content' => "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;'>
                    <div style='text-align: center; margin-bottom: 20px;'>
                        <img src='{{ logo_url }}' alt='SENID Logo' style='max-width: 200px;'>
                    </div>
                    <h2 style='color: #2c3e50; margin-bottom: 20px;'>Votre carte consulaire est prête !</h2>
                    <p style='color: #34495e; line-height: 1.6;'>Cher(e) <strong>{{ nom }}</strong>,</p>
                    <p style='color: #34495e; line-height: 1.6;'>Nous avons le plaisir de vous informer que votre nouvelle carte consulaire a été créée avec succès.</p>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Détails de votre carte :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            <li style='margin: 10px 0;'><strong>Numéro de carte :</strong> {{ card_number }}</li>
                            <li style='margin: 10px 0;'><strong>Date d'émission :</strong> {{ issue_date }}</li>
                            <li style='margin: 10px 0;'><strong>Date d'expiration :</strong> {{ expiry_date }}</li>
                            <li style='margin: 10px 0;'><strong>Consulat :</strong> {{ consulate }}</li>
                        </ul>
                    </div>
                    <p style='color: #34495e; line-height: 1.6;'>Vous pouvez retirer votre carte au consulat aux heures d'ouverture habituelles.</p>
                    <div style='margin: 30px 0; text-align: center;'>
                        <a href='{{ card_details_url }}' style='background-color: #3498db; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block;'>Voir les détails de ma carte</a>
                    </div>
                    <p style='color: #7f8c8d; font-size: 0.9em;'>Pour toute question, contactez-nous : {{ support_email }}</p>
                    <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                    <p style='color: #7f8c8d; font-size: 0.8em; text-align: center;'>Ce message est généré automatiquement, merci de ne pas y répondre.</p>
                </div>",
                'enabled' => true,
            ],
            [
                'channel' => 'email',
                'type' => 'card_expiry_reminder',
                'name' => 'Rappel expiration carte',
                'subject' => '⚠️ Votre carte consulaire expire bientôt',
                'content' => "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;'>
                    <div style='text-align: center; margin-bottom: 20px;'>
                        <img src='{{ logo_url }}' alt='SENID Logo' style='max-width: 200px;'>
                    </div>
                    <h2 style='color: #e74c3c; margin-bottom: 20px;'>⚠️ Attention : Carte consulaire expirant bientôt</h2>
                    <p style='color: #34495e; line-height: 1.6;'>Cher(e) <strong>{{ nom }}</strong>,</p>
                    <p style='color: #34495e; line-height: 1.6;'>Nous vous informons que votre carte consulaire expire dans <strong>{{ days_until_expiry }} jours</strong>.</p>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Détails de votre carte :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            <li style='margin: 10px 0;'><strong>Numéro de carte :</strong> {{ card_number }}</li>
                            <li style='margin: 10px 0;'><strong>Date d'expiration :</strong> {{ expiry_date }}</li>
                            <li style='margin: 10px 0;'><strong>Consulat :</strong> {{ consulate }}</li>
                        </ul>
                    </div>
                    <p style='color: #e74c3c; font-weight: bold;'>Pour éviter toute interruption de service, nous vous recommandons de renouveler votre carte dès que possible.</p>
                    <div style='margin: 30px 0; text-align: center;'>
                        <a href='{{ renewal_url }}' style='background-color: #3498db; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block;'>Renouveler ma carte</a>
                    </div>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Informations importantes :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            <li style='margin: 10px 0;'>Préparez les documents nécessaires pour le renouvellement</li>
                            <li style='margin: 10px 0;'>Prenez rendez-vous au consulat si nécessaire</li>
                            <li style='margin: 10px 0;'>Vérifiez les frais de renouvellement applicables</li>
                        </ul>
                    </div>
                    <p style='color: #7f8c8d; font-size: 0.9em;'>Pour toute question, contactez-nous : {{ support_email }}</p>
                    <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                    <p style='color: #7f8c8d; font-size: 0.8em; text-align: center;'>Ce message est généré automatiquement, merci de ne pas y répondre.</p>
                </div>",
                'enabled' => true,
            ],

            // Consulats
            [
                'channel' => 'email',
                'type' => 'consulate_created',
                'name' => 'Nouveau consulat créé',
                'subject' => 'Nouveau consulat SENID : {{ consulate }}',
                'content' => "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;'>
                    <div style='text-align: center; margin-bottom: 20px;'>
                        <img src='{{ logo_url }}' alt='SENID Logo' style='max-width: 200px;'>
                    </div>
                    <h2 style='color: #2c3e50; margin-bottom: 20px;'>Nouveau consulat créé</h2>
                    <p style='color: #34495e; line-height: 1.6;'>Un nouveau consulat a été créé dans le système SENID.</p>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Détails du consulat :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            <li style='margin: 10px 0;'><strong>Nom :</strong> {{ consulate }}</li>
                            <li style='margin: 10px 0;'><strong>Code :</strong> {{ code }}</li>
                            <li style='margin: 10px 0;'><strong>Ville :</strong> {{ city }}</li>
                            <li style='margin: 10px 0;'><strong>Pays :</strong> {{ country }}</li>
                            <li style='margin: 10px 0;'><strong>Date de création :</strong> {{ creation_date }}</li>
                        </ul>
                    </div>
                    <div style='margin: 30px 0; text-align: center;'>
                        <a href='{{ consulate_url }}' style='background-color: #3498db; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block;'>Voir les détails du consulat</a>
                    </div>
                    <p style='color: #7f8c8d; font-size: 0.9em;'>Pour toute question, contactez-nous : {{ support_email }}</p>
                    <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                    <p style='color: #7f8c8d; font-size: 0.8em; text-align: center;'>Ce message est généré automatiquement, merci de ne pas y répondre.</p>
                </div>",
                'enabled' => true,
            ],
            [
                'channel' => 'email',
                'type' => 'consulate_updated',
                'name' => 'Consulat modifié',
                'subject' => 'Mise à jour du consulat SENID : {{ consulate }}',
                'content' => "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;'>
                    <div style='text-align: center; margin-bottom: 20px;'>
                        <img src='{{ logo_url }}' alt='SENID Logo' style='max-width: 200px;'>
                    </div>
                    <h2 style='color: #2c3e50; margin-bottom: 20px;'>Mise à jour du consulat</h2>
                    <p style='color: #34495e; line-height: 1.6;'>Les informations du consulat ont été mises à jour.</p>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Détails mis à jour :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            <li style='margin: 10px 0;'><strong>Nom :</strong> {{ consulate }}</li>
                            <li style='margin: 10px 0;'><strong>Code :</strong> {{ code }}</li>
                            <li style='margin: 10px 0;'><strong>Ville :</strong> {{ city }}</li>
                            <li style='margin: 10px 0;'><strong>Pays :</strong> {{ country }}</li>
                            <li style='margin: 10px 0;'><strong>Date de mise à jour :</strong> {{ update_date }}</li>
                            <li style='margin: 10px 0;'><strong>Modifications :</strong> {{ modified_fields }}</li>
                        </ul>
                    </div>
                    <div style='margin: 30px 0; text-align: center;'>
                        <a href='{{ consulate_url }}' style='background-color: #3498db; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block;'>Voir les détails du consulat</a>
                    </div>
                    <p style='color: #7f8c8d; font-size: 0.9em;'>Pour toute question, contactez-nous : {{ support_email }}</p>
                    <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                    <p style='color: #7f8c8d; font-size: 0.8em; text-align: center;'>Ce message est généré automatiquement, merci de ne pas y répondre.</p>
                </div>",
                'enabled' => true,
            ],
            [
                'channel' => 'email',
                'type' => 'consulate_deleted',
                'name' => 'Consulat supprimé',
                'subject' => 'Suppression du consulat SENID : {{ consulate }}',
                'content' => "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;'>
                    <div style='text-align: center; margin-bottom: 20px;'>
                        <img src='{{ logo_url }}' alt='SENID Logo' style='max-width: 200px;'>
                    </div>
                    <h2 style='color: #e74c3c; margin-bottom: 20px;'>Suppression du consulat</h2>
                    <p style='color: #34495e; line-height: 1.6;'>Le consulat suivant a été supprimé du système SENID.</p>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Détails du consulat supprimé :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            <li style='margin: 10px 0;'><strong>Nom :</strong> {{ consulate }}</li>
                            <li style='margin: 10px 0;'><strong>Code :</strong> {{ code }}</li>
                            <li style='margin: 10px 0;'><strong>Ville :</strong> {{ city }}</li>
                            <li style='margin: 10px 0;'><strong>Pays :</strong> {{ country }}</li>
                            <li style='margin: 10px 0;'><strong>Date de suppression :</strong> {{ deletion_date }}</li>
                        </ul>
                    </div>
                    <p style='color: #e74c3c; font-weight: bold;'>Cette action est irréversible. Toutes les données associées à ce consulat ont été archivées.</p>
                    <p style='color: #7f8c8d; font-size: 0.9em;'>Pour toute question, contactez-nous : {{ support_email }}</p>
                    <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                    <p style='color: #7f8c8d; font-size: 0.8em; text-align: center;'>Ce message est généré automatiquement, merci de ne pas y répondre.</p>
                </div>",
                'enabled' => true,
            ],

            // Système
            [
                'channel' => 'email',
                'type' => 'system_alert',
                'name' => 'Alerte système',
                'subject' => '⚠️ Alerte système SENID',
                'content' => "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;'>
                    <div style='text-align: center; margin-bottom: 20px;'>
                        <img src='{{ logo_url }}' alt='SENID Logo' style='max-width: 200px;'>
                    </div>
                    <h2 style='color: #e74c3c; margin-bottom: 20px;'>⚠️ Alerte système</h2>
                    <p style='color: #34495e; line-height: 1.6;'>Une alerte système a été générée dans SENID.</p>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Détails de l'alerte :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            <li style='margin: 10px 0;'><strong>Type d'alerte :</strong> {{ alert_type }}</li>
                            <li style='margin: 10px 0;'><strong>Niveau :</strong> {{ alert_level }}</li>
                            <li style='margin: 10px 0;'><strong>Date :</strong> {{ alert_date }}</li>
                            <li style='margin: 10px 0;'><strong>Message :</strong> {{ message }}</li>
                        </ul>
                    </div>
                    <p style='color: #e74c3c; font-weight: bold;'>Action requise : {{ required_action }}</p>
                    <div style='margin: 30px 0; text-align: center;'>
                        <a href='{{ dashboard_url }}' style='background-color: #3498db; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block;'>Accéder au tableau de bord</a>
                    </div>
                    <p style='color: #7f8c8d; font-size: 0.9em;'>Pour toute question, contactez-nous : {{ support_email }}</p>
                    <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                    <p style='color: #7f8c8d; font-size: 0.8em; text-align: center;'>Ce message est généré automatiquement, merci de ne pas y répondre.</p>
                </div>",
                'enabled' => true,
            ],

            // Services consulaires
            [
                'channel' => 'email',
                'type' => 'service_request_created',
                'name' => 'Nouvelle demande de service',
                'subject' => 'Confirmation de votre demande de service consulaire',
                'content' => "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;'>
                    <div style='text-align: center; margin-bottom: 20px;'>
                        <img src='{{ logo_url }}' alt='SENID Logo' style='max-width: 200px;'>
                    </div>
                    <h2 style='color: #2c3e50; margin-bottom: 20px;'>Demande de service enregistrée</h2>
                    <p style='color: #34495e; line-height: 1.6;'>Cher(e) <strong>{{ nom }}</strong>,</p>
                    <p style='color: #34495e; line-height: 1.6;'>Nous confirmons la réception de votre demande de service consulaire.</p>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Détails de votre demande :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            <li style='margin: 10px 0;'><strong>Service :</strong> {{ service_name }}</li>
                            <li style='margin: 10px 0;'><strong>Numéro de demande :</strong> {{ request_number }}</li>
                            <li style='margin: 10px 0;'><strong>Date de demande :</strong> {{ request_date }}</li>
                            <li style='margin: 10px 0;'><strong>Statut :</strong> {{ status }}</li>
                            <li style='margin: 10px 0;'><strong>Consulat :</strong> {{ consulate }}</li>
                        </ul>
                    </div>
                    <p style='color: #34495e; line-height: 1.6;'>Nous traiterons votre demande dans les plus brefs délais.</p>
                    <div style='margin: 30px 0; text-align: center;'>
                        <a href='{{ request_details_url }}' style='background-color: #3498db; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block;'>Suivre ma demande</a>
                    </div>
                    <p style='color: #7f8c8d; font-size: 0.9em;'>Pour toute question, contactez-nous : {{ support_email }}</p>
                    <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                    <p style='color: #7f8c8d; font-size: 0.8em; text-align: center;'>Ce message est généré automatiquement, merci de ne pas y répondre.</p>
                </div>",
                'enabled' => true,
            ],
            [
                'channel' => 'email',
                'type' => 'service_request_updated',
                'name' => 'Mise à jour de demande de service',
                'subject' => 'Mise à jour de votre demande de service consulaire',
                'content' => "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;'>
                    <div style='text-align: center; margin-bottom: 20px;'>
                        <img src='{{ logo_url }}' alt='SENID Logo' style='max-width: 200px;'>
                    </div>
                    <h2 style='color: #2c3e50; margin-bottom: 20px;'>Mise à jour de votre demande</h2>
                    <p style='color: #34495e; line-height: 1.6;'>Cher(e) <strong>{{ nom }}</strong>,</p>
                    <p style='color: #34495e; line-height: 1.6;'>Le statut de votre demande de service a été mis à jour.</p>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Détails de la mise à jour :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            <li style='margin: 10px 0;'><strong>Service :</strong> {{ service_name }}</li>
                            <li style='margin: 10px 0;'><strong>Numéro de demande :</strong> {{ request_number }}</li>
                            <li style='margin: 10px 0;'><strong>Nouveau statut :</strong> {{ new_status }}</li>
                            <li style='margin: 10px 0;'><strong>Date de mise à jour :</strong> {{ update_date }}</li>
                            <li style='margin: 10px 0;'><strong>Commentaire :</strong> {{ comment }}</li>
                        </ul>
                    </div>
                    <div style='margin: 30px 0; text-align: center;'>
                        <a href='{{ request_details_url }}' style='background-color: #3498db; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block;'>Voir les détails</a>
                    </div>
                    <p style='color: #7f8c8d; font-size: 0.9em;'>Pour toute question, contactez-nous : {{ support_email }}</p>
                    <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                    <p style='color: #7f8c8d; font-size: 0.8em; text-align: center;'>Ce message est généré automatiquement, merci de ne pas y répondre.</p>
                </div>",
                'enabled' => true,
            ],

            // Rendez-vous
            [
                'channel' => 'email',
                'type' => 'appointment_created',
                'name' => 'Nouveau rendez-vous',
                'subject' => 'Confirmation de votre rendez-vous consulaire',
                'content' => "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;'>
                    <div style='text-align: center; margin-bottom: 20px;'>
                        <img src='{{ logo_url }}' alt='SENID Logo' style='max-width: 200px;'>
                    </div>
                    <h2 style='color: #2c3e50; margin-bottom: 20px;'>Rendez-vous confirmé</h2>
                    <p style='color: #34495e; line-height: 1.6;'>Cher(e) <strong>{{ nom }}</strong>,</p>
                    <p style='color: #34495e; line-height: 1.6;'>Votre rendez-vous consulaire a été confirmé.</p>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Détails du rendez-vous :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            <li style='margin: 10px 0;'><strong>Service :</strong> {{ service_name }}</li>
                            <li style='margin: 10px 0;'><strong>Date :</strong> {{ appointment_date }}</li>
                            <li style='margin: 10px 0;'><strong>Heure :</strong> {{ appointment_time }}</li>
                            <li style='margin: 10px 0;'><strong>Lieu :</strong> {{ location }}</li>
                            <li style='margin: 10px 0;'><strong>Consulat :</strong> {{ consulate }}</li>
                        </ul>
                    </div>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Documents à apporter :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            {{ required_documents }}
                        </ul>
                    </div>
                    <div style='margin: 30px 0; text-align: center;'>
                        <a href='{{ appointment_details_url }}' style='background-color: #3498db; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block;'>Voir les détails</a>
                    </div>
                    <p style='color: #7f8c8d; font-size: 0.9em;'>Pour toute question, contactez-nous : {{ support_email }}</p>
                    <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                    <p style='color: #7f8c8d; font-size: 0.8em; text-align: center;'>Ce message est généré automatiquement, merci de ne pas y répondre.</p>
                </div>",
                'enabled' => true,
            ],
            [
                'channel' => 'email',
                'type' => 'appointment_reminder',
                'name' => 'Rappel de rendez-vous',
                'subject' => '⚠️ Rappel : Votre rendez-vous consulaire demain',
                'content' => "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;'>
                    <div style='text-align: center; margin-bottom: 20px;'>
                        <img src='{{ logo_url }}' alt='SENID Logo' style='max-width: 200px;'>
                    </div>
                    <h2 style='color: #e74c3c; margin-bottom: 20px;'>⚠️ Rappel de rendez-vous</h2>
                    <p style='color: #34495e; line-height: 1.6;'>Cher(e) <strong>{{ nom }}</strong>,</p>
                    <p style='color: #34495e; line-height: 1.6;'>Nous vous rappelons votre rendez-vous consulaire de demain.</p>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Détails du rendez-vous :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            <li style='margin: 10px 0;'><strong>Service :</strong> {{ service_name }}</li>
                            <li style='margin: 10px 0;'><strong>Date :</strong> {{ appointment_date }}</li>
                            <li style='margin: 10px 0;'><strong>Heure :</strong> {{ appointment_time }}</li>
                            <li style='margin: 10px 0;'><strong>Lieu :</strong> {{ location }}</li>
                            <li style='margin: 10px 0;'><strong>Consulat :</strong> {{ consulate }}</li>
                        </ul>
                    </div>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>N\'oubliez pas d\'apporter :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            {{ required_documents }}
                        </ul>
                    </div>
                    <p style='color: #e74c3c; font-weight: bold;'>En cas d\'impossibilité, merci de nous contacter au plus vite pour reporter le rendez-vous.</p>
                    <div style='margin: 30px 0; text-align: center;'>
                        <a href='{{ appointment_details_url }}' style='background-color: #3498db; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block;'>Voir les détails</a>
                    </div>
                    <p style='color: #7f8c8d; font-size: 0.9em;'>Pour toute question, contactez-nous : {{ support_email }}</p>
                    <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                    <p style='color: #7f8c8d; font-size: 0.8em; text-align: center;'>Ce message est généré automatiquement, merci de ne pas y répondre.</p>
                </div>",
                'enabled' => true,
            ],

            // Paiements
            [
                'channel' => 'email',
                'type' => 'payment_confirmation',
                'name' => 'Confirmation de paiement',
                'subject' => 'Confirmation de votre paiement SENID',
                'content' => "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;'>
                    <div style='text-align: center; margin-bottom: 20px;'>
                        <img src='{{ logo_url }}' alt='SENID Logo' style='max-width: 200px;'>
                    </div>
                    <h2 style='color: #2c3e50; margin-bottom: 20px;'>Paiement confirmé</h2>
                    <p style='color: #34495e; line-height: 1.6;'>Cher(e) <strong>{{ nom }}</strong>,</p>
                    <p style='color: #34495e; line-height: 1.6;'>Nous confirmons la réception de votre paiement.</p>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Détails du paiement :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            <li style='margin: 10px 0;'><strong>Service :</strong> {{ service_name }}</li>
                            <li style='margin: 10px 0;'><strong>Montant :</strong> {{ amount }}</li>
                            <li style='margin: 10px 0;'><strong>Date :</strong> {{ payment_date }}</li>
                            <li style='margin: 10px 0;'><strong>Référence :</strong> {{ payment_reference }}</li>
                            <li style='margin: 10px 0;'><strong>Mode de paiement :</strong> {{ payment_method }}</li>
                        </ul>
                    </div>
                    <div style='margin: 30px 0; text-align: center;'>
                        <a href='{{ receipt_url }}' style='background-color: #3498db; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block;'>Télécharger le reçu</a>
                    </div>
                    <p style='color: #7f8c8d; font-size: 0.9em;'>Pour toute question, contactez-nous : {{ support_email }}</p>
                    <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                    <p style='color: #7f8c8d; font-size: 0.8em; text-align: center;'>Ce message est généré automatiquement, merci de ne pas y répondre.</p>
                </div>",
                'enabled' => true,
            ],

            // Alertes de sécurité
            [
                'channel' => 'email',
                'type' => 'security_alert',
                'name' => 'Alerte de sécurité',
                'subject' => '⚠️ Alerte de sécurité SENID',
                'content' => "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;'>
                    <div style='text-align: center; margin-bottom: 20px;'>
                        <img src='{{ logo_url }}' alt='SENID Logo' style='max-width: 200px;'>
                    </div>
                    <h2 style='color: #e74c3c; margin-bottom: 20px;'>⚠️ Alerte de sécurité</h2>
                    <p style='color: #34495e; line-height: 1.6;'>Cher(e) <strong>{{ nom }}</strong>,</p>
                    <p style='color: #34495e; line-height: 1.6;'>Nous avons détecté une activité inhabituelle sur votre compte.</p>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Détails de l'alerte :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            <li style='margin: 10px 0;'><strong>Type d'alerte :</strong> {{ alert_type }}</li>
                            <li style='margin: 10px 0;'><strong>Date :</strong> {{ alert_date }}</li>
                            <li style='margin: 10px 0;'><strong>IP :</strong> {{ ip_address }}</li>
                            <li style='margin: 10px 0;'><strong>Localisation :</strong> {{ location }}</li>
                        </ul>
                    </div>
                    <p style='color: #e74c3c; font-weight: bold;'>Si vous n'êtes pas à l'origine de cette activité, veuillez changer immédiatement votre mot de passe.</p>
                    <div style='margin: 30px 0; text-align: center;'>
                        <a href='{{ security_settings_url }}' style='background-color: #3498db; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block;'>Paramètres de sécurité</a>
                    </div>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Recommandations de sécurité :</h3>
                        <ul style='list-style: none; padding: 0;'>
                            <li style='margin: 10px 0;'>Changez votre mot de passe</li>
                            <li style='margin: 10px 0;'>Activez l'authentification à deux facteurs</li>
                            <li style='margin: 10px 0;'>Vérifiez vos connexions récentes</li>
                        </ul>
                    </div>
                    <p style='color: #7f8c8d; font-size: 0.9em;'>Pour toute question, contactez-nous : {{ support_email }}</p>
                    <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                    <p style='color: #7f8c8d; font-size: 0.8em; text-align: center;'>Ce message est généré automatiquement, merci de ne pas y répondre.</p>
                </div>",
                'enabled' => true,
            ],

            // Anniversaire citoyen
            [
                'channel' => 'email',
                'type' => 'birthday_greetings',
                'name' => 'Joyeux anniversaire citoyen',
                'subject' => 'Joyeux anniversaire {{ first_name }} !',
                'content' => "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px;'>
                    <div style='text-align: center; margin-bottom: 20px;'>
                        <img src='{{ logo_url }}' alt='SENID Logo' style='max-width: 200px;'>
                    </div>
                    <h2 style='color: #2c3e50; margin-bottom: 20px;'>Joyeux anniversaire, {{ first_name }} !</h2>
                    <p style='color: #34495e; line-height: 1.6;'>Cher(e) <strong>{{ first_name }} {{ last_name }}</strong>,</p>
                    <p style='color: #34495e; line-height: 1.6;'>Toute l'équipe du {{ consulate }} vous souhaite un merveilleux anniversaire et beaucoup de bonheur pour cette nouvelle année de vie.</p>
                    <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='color: #2c3e50; margin-top: 0;'>Un message de la part du {{ entity_type }} :</h3>
                        <p style='margin: 10px 0;'><em>&quot;Au nom de toute la communauté, je vous adresse mes vœux les plus chaleureux. Profitez pleinement de votre journée !&quot;</em></p>
                        <p style='margin: 10px 0; text-align: right;'><strong>{{ entity_head }}</strong><br>{{ entity_type }} du {{ consulate }}</p>
                    </div>
                    <div style='margin: 30px 0; text-align: center;'>
                        <img src='{{ logo_url }}' alt='Logo' style='max-width: 120px;'>
                    </div>
                    <p style='color: #7f8c8d; font-size: 0.9em;'>Ce message vous est adressé automatiquement par la plateforme SENID.</p>
                    <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                    <p style='color: #7f8c8d; font-size: 0.8em; text-align: center;'>Merci de ne pas répondre à cet email.</p>
                </div>",
                'enabled' => true,
            ],

            // Anniversaire citoyen - WhatsApp
            [
                'channel' => 'whatsapp',
                'type' => 'birthday_greetings',
                'name' => 'Joyeux anniversaire citoyen (WhatsApp)',
                'subject' => null,
                'content' => "🎉 Joyeux anniversaire {{ first_name }} ! Toute l'équipe du {{ consulate }} et le {{ entity_type }} {{ entity_head }} vous souhaitent une belle journée et beaucoup de bonheur !",
                'enabled' => true,
            ],
        ];

        foreach ($templates as $template) {
            NotificationTemplate::updateOrCreate(
                ['channel' => $template['channel'], 'type' => $template['type']],
                $template
            );
        }
    }
}
