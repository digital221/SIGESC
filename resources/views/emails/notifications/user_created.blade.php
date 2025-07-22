@component('mail::message')
# Bienvenue sur SENID

Un compte utilisateur vient d'être créé pour vous sur la plateforme SENID.

- **Nom** : {{ $notifiable->name }}
- **Email** : {{ $notifiable->email }}
@if(isset($temporaryPassword) && $temporaryPassword)
    - **Mot de passe temporaire** : {{ $temporaryPassword }}
@endif

@component('mail::button', ['url' => url('/login')])
Se connecter
@endcomponent

Merci d'utiliser la plateforme SENID.
@endcomponent
