{{-- Ce composant affiche un bouton d'options d'impression avancées --}}
@props(['cardId'])

<a href="{{ route('printing.cards.print-form', ['card' => $cardId]) }}" class="btn btn-info btn-sm" title="Options d'impression recto-verso">
    <i class="fas fa-print"></i> Impression avancée
    <span class="badge badge-light">Recto-verso</span>
</a>
