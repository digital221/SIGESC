@component('mail::message')
# Rappel : Votre carte consulaire expire bientôt

Cher(e) {{ $notifiable->first_name }},

Nous vous informons que votre carte consulaire expire dans {{ now()->diffInDays($card->expiry_date) }} jours.

**Détails de votre carte :**
- Numéro : {{ $card->card_number }}
- Date d'expiration : {{ $card->expiry_date->format('d/m/Y') }}
- Consulat : {{ $card->consulate->name }}

Pour éviter toute interruption de service, nous vous recommandons de renouveler votre carte dès que possible.

@component('mail::button', ['url' => url('/cards/renew/' . $card->id)])
Renouveler ma carte
@endcomponent

Si vous avez déjà renouvelé votre carte, veuillez ignorer ce message.

Merci,<br>
{{ config('app.name') }}
@endcomponent
