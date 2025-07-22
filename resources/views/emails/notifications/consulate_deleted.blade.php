@component('mail::message')
# Consulat supprimé

Un consulat a été supprimé :

- **Nom** : {{ $consulate->name }}
- **Code** : {{ $consulate->code }}
- **Lieu** : {{ $consulate->city }}, {{ $consulate->country }}

Merci,<br>
{{ config('app.name') }}
@endcomponent
