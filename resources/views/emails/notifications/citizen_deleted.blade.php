@component('mail::message')
# Citoyen supprimé

Un citoyen a été supprimé :

- **Nom** : {{ $citizen->first_name }} {{ $citizen->last_name }}
- **Code** : {{ $citizen->citizen_code }}
- **Consulat** : {{ $citizen->consulate->name }}

Merci,<br>
{{ config('app.name') }}
@endcomponent
