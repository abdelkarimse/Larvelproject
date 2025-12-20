<x-layouts.app>
    <div class="px-6 py-8 max-w-6xl mx-auto">
        <div class="fixed top-4 right-4 z-50 space-y-4">
            @if (session('success'))
                <div class="alert bg-primary text-white" id="alert-success">
                    {{ session('message', 'Opération réussie') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert bg-red-600 text-white" id="alert-error">
                    {{ session('message') }}
                </div>
            @endif
        </div>
        <script>
            setTimeout(() => {
                ['alert-success', 'alert-error'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.remove();
                });
            }, 3000);
        </script>
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold">Gestion des users</h1>
            <a href="{{ route('dashboard.users.create') }}" class="btn btn-primary">
                Ajouter un user
            </a>
        </div>
        <div class="overflow-x-auto bg-base-100 shadow rounded-lg">
            <table class="table w-full">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="font-medium">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td class="text-right space-x-2">
                                <a href="{{ route('dashboard.users.edit', $user) }}" class="btn btn-sm btn-secondary">
                                    Modifier
                                </a>

                                <button type="button" class="btn btn-sm btn-error"
                                    onclick="document.getElementById('delete_modal_{{ $user->id }}').showModal()">
                                    Supprimer
                                </button>
                            </td>
                        </tr>

                        <dialog id="delete_modal_{{ $user->id }}" class="modal">
                            <div class="modal-box">
                                <h3 class="font-bold text-lg text-error">
                                    ⚠️ Confirmation
                                </h3>

                                <p class="py-4">
                                    Voulez-vous supprimer définitivement
                                    <b>"{{ $user->name }}"</b> ?
                                </p>

                                <div class="modal-action">
                                    <form method="dialog">
                                        <button class="btn">Annuler</button>
                                    </form>

                                    <form action="{{ route('dashboard.users.destroy', $user) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-error">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </dialog>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-6 text-gray-500">
                                Aucun livre trouvé
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>


        <div class="mt-6">
            <p class="text-sm text-gray-500">
                Page {{ $users->currentPage() }} sur {{ $users->lastPage() }}
            </p>
            {{ $users->links() }}
        </div>

    </div>
</x-layouts.app>
