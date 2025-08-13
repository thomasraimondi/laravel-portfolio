        <!-- Modal di conferma eliminazione -->
        <div id="deleteModal" class="fixed inset-0 bg-black/75 text-white justify-center items-center hidden z-50">
            <div class="flex flex-col justify-center  gap-6 p-4 border-2 border-white rounded-md bg-black w-1/2 mx-auto">
                <h1 class="text-2xl font-bold">Conferma eliminazione</h1>
                <p>Sei sicuro di voler eliminare?</p>
                <div class="flex flex-col sm:flex-row justify-end gap-2">
                    <x-secondary-button class="w-full sm:w-auto" onclick="hideDeleteModal()">Annulla</x-secondary-button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <x-danger-button class="w-full sm:w-auto" type="submit">Elimina</x-danger-button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showDeleteModal(id,table) {
            const modal = document.getElementById('deleteModal');
            const form = document.getElementById('deleteForm');
            
            // Aggiorna l'action del form con l'ID del progetto
            form.action = `/${table}/${id}`;
            
            // Mostra il modal
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function hideDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Chiudi il modal cliccando fuori dall'area del contenuto
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideDeleteModal();
            }
        });
    </script>