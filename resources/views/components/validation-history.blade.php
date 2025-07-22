@props(['card'])

<div class="bg-white shadow rounded-lg p-6">
    <h3 class="text-lg font-semibold mb-4">Historique des validations</h3>

    <div class="space-y-4">
        @foreach($card->validationHistory()->with('user')->latest()->get() as $history)
            <div class="border-l-4 {{ $history->action === 'rejected' ? 'border-red-500' : 'border-green-500' }} pl-4 py-2">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-medium">
                            @switch($history->action)
                                @case('submitted')
                                    Soumission
                                    @break
                                @case('validated')
                                    Validation
                                    @break
                                @case('approved')
                                    Approbation
                                    @break
                                @case('rejected')
                                    Rejet
                                    @break
                            @endswitch
                        </p>
                        <p class="text-sm text-gray-600">
                            Par {{ $history->user->name }} le {{ $history->created_at->format('d/m/Y H:i') }}
                        </p>
                        @if($history->comment)
                            <p class="mt-1 text-sm text-gray-700">{{ $history->comment }}</p>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
