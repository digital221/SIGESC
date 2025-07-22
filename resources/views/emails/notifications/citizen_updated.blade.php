@component('mail::message')
# Informations citoyen modifiées

Les informations d'un citoyen ont été mises à jour :

- **Nom** : {{ $citizen->first_name }} {{ $citizen->last_name }}
- **Code** : {{ $citizen->citizen_code }}
- **Consulat** : {{ $citizen->consulate->name }}

@component('mail::button', ['url' => url('/citizens/' . $citizen->id)])
Voir la fiche citoyen
@endcomponent

Merci,<br>
{{ config('app.name') }}
@endcomponent
