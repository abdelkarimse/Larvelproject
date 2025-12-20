<x-layouts.app>
    <div class="fixed top-4 right-4 z-50 space-y-4">

        {{-- Success --}}
        @if (session('success'))
            <div class="alert shadow-lg bg-primary text-white rounded-lg" id="alert-success">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('message', 'Operation completed successfully!') }}</span>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="alert shadow-lg bg-red-600 text-white rounded-lg" id="alert-error">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-width="2" d="M18.364 5.636L5.636 18.364M6 6l12 12" />
                    </svg>
                    <span>{{ session('message') }}</span>
                </div>
            </div>
        @endif

        @if (session('warning'))
            <div class="alert shadow-lg bg-yellow-400 text-black rounded-lg" id="alert-warning">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-width="2" d="M12 9v4m0 4h.01" />
                    </svg>
                    <span>{{ session('warning') }}</span>
                </div>
            </div>
        @endif

    </div>

    <script>
        setTimeout(() => {
            ['alert-success', 'alert-error', 'alert-warning'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.style.display = 'none';
            });
        }, 3000);
    </script>
    <div class="px-6 py-8 max-w-6xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold"> Emprunts en Cours</h1>
            <a href="{{ route('dashboard.loans.create') }}" class="btn btn-primary"> Nouveau Prêt</a>
        </div>


        <div class="bg-base-100 shadow rounded-lg p-6">
            @if ($loans->isEmpty())
                <div class="flex items-center gap-2 text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        class="stroke-current shrink-0 w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>Aucun emprunt n'est actuellement en cours.</span>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead>
                            <tr>
                                <th>Livre (Titre / Auteur)</th>
                                <th>Emprunteur</th>
                                <th>Date d'Emprunt</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($loans as $loan)
                                <tr>
                                    <td>
                                        <strong>{{ $loan->book->title }}</strong><br>
                                        <span class="text-sm opacity-50">{{ $loan->book->author }}</span>
                                    </td>
                                    <td>
                                        {{ $loan->student->name }}<br>
                                        <span class="text-sm opacity-50">{{ $loan->student->email }}</span>
                                    </td>
                                    <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                                    <td>
                                        <form action="{{ route('dashboard.loans.return', $loan->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-success btn-sm"
                                                onclick="return confirm('Confirmer la restitution de ce livre ?')">
                                                Restituer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    <p class="text-sm text-gray-500">
                        Page {{ $loans->currentPage() }} sur {{ $loans->lastPage() }}
                    </p>
                    {{ $loans->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
