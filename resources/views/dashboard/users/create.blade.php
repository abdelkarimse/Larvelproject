<x-layouts.app >
    <div class="px-6 py-8 max-w-3xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold">Ajouter un user</h1>
            <a href="{{ route('dashboard.users.index') }}" class="btn">Retour</a>
        </div>

        <div class="bg-base-100 shadow rounded-lg p-6">
            <form action="{{ route('dashboard.users.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label class="block font-semibold mb-2" for="name">Nom *</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required
                        class="input input-bordered w-full" />
                    @error('name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-semibold mb-2" for="email">Email *</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required
                        class="input input-bordered w-full" />
                    @error('email')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('dashboard.users.index') }}" class="btn">Annuler</a>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
