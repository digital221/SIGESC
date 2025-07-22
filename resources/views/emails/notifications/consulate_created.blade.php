@component('mail::message')
# Nouveau consulat créé

Un nouveau consulat a été créé :

- **Nom** : {{ $consulate->name }}
- **Code** : {{ $consulate->code }}
- **Lieu** : {{ $consulate->city }}, {{ $consulate->country }}

@component('mail::button', ['url' => url('/consulates/' . $consulate->id)])
Voir le consulat
@endcomponent

Merci,<br>
{{ config('app.name') }}
@endcomponent
