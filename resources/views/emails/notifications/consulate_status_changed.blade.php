@component('mail::message')
# Statut du consulat modifié

Le statut d'un consulat a été {{ $consulate->is_active ? 'activé' : 'désactivé' }} :

- **Nom** : {{ $consulate->name }}
- **Code** : {{ $consulate->code }}
- **Lieu** : {{ $consulate->city }}, {{ $consulate->country }}

@component('mail::button', ['url' => url('/consulates/' . $consulate->id)])
Voir le consulat
@endcomponent

Merci,<br>
{{ config('app.name') }}
@endcomponent
