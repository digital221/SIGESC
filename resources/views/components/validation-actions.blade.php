@props(['card'])

<div class="bg-white shadow rounded-lg p-6">
    <h3 class="text-lg font-semibold mb-4">Actions de validation</h3>

    <div class="space-y-4">
        @if($card->status === 'draft' && auth()->user()->hasRole('agent'))
            <form action="{{ route('cards.submit', $card) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="comment" class="block text-sm font-medium text-gray-700">Commentaire</label>
                    <textarea name="comment" id="comment" rows="3"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>
                <button type="submit"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Soumettre pour validation
                </button>
            </form>
        @endif

        @if($card->status === 'submitted' && auth()->user()->hasRole('supervisor'))
            <form action="{{ route('cards.validate', $card) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="comment" class="block text-sm font-medium text-gray-700">Commentaire</label>
                    <textarea name="comment" id="comment" rows="3"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>
                <div class="flex space-x-4">
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        Valider
                    </button>
                    <button type="button" onclick="showRejectModal()"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        Rejeter
                    </button>
                </div>
            </form>
        @endif

        @if($card->status === 'supervisor_validated' && auth()->user()->hasRole('admin'))
            <form action="{{ route('cards.approve', $card) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="comment" class="block text-sm font-medium text-gray-700">Commentaire</label>
                    <textarea name="comment" id="comment" rows="3"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>
                <div class="flex space-x-4">
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        Approuver
                    </button>
                    <button type="button" onclick="showRejectModal()"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        Rejeter
                    </button>
                </div>
            </form>
        @endif
    </div>

    <!-- Modal de rejet -->
    <div id="rejectModal" class="hidden fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center">
        <div class="bg-white rounded-lg p-6 max-w-lg w-full">
            <h3 class="text-lg font-semibold mb-4">Rejeter la carte</h3>
            <form action="{{ route('cards.reject', $card) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="rejection_reason" class="block text-sm font-medium text-gray-700">Motif du rejet</label>
                    <textarea name="rejection_reason" id="rejection_reason" rows="3" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>
                <div class="flex justify-end space-x-4">
                    <button type="button" onclick="hideRejectModal()"
                        class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Annuler
                    </button>
                    <button type="submit"
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700">
                        Confirmer le rejet
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showRejectModal() {
            document.getElementById('rejectModal').classList.remove('hidden');
        }

        function hideRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
        }
    </script>
</div>
