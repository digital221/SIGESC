@component('mail::message')
# {{ $title }}

{{ $message }}

@if(isset($actionUrl) && isset($actionText))
    @component('mail::button', ['url' => $actionUrl])
    {{ $actionText }}
    @endcomponent
@endif

Merci d'utiliser la plateforme SIGESC.
@endcomponent
