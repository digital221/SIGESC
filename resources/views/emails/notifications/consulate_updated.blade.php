@component('mail::message')
# Consulat modifié

Les informations d'un consulat ont été mises à jour :

- **Nom** : {{ $consulate->name }}
- **Code** : {{ $consulate->code }}
- **Lieu** : {{ $consulate->city }}, {{ $consulate->country }}

@component('mail::button', ['url' => url('/consulates/' . $consulate->id)])
Voir le consulat
@endcomponent

Merci,<br>
{{ config('app.name') }}
@endcomponent
