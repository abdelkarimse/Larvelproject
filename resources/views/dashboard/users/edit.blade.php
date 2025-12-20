<x-layouts.app
>
    <div class="px-6 py-8 max-w-3xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold">Modifier user </h1>
            <a href="{{ route('dashboard.users.index') }}" class="btn">Retour</a>
        </div>

        <div class="bg-base-100 shadow rounded-lg p-6">
            <form action="{{ route('dashboard.users.update', $user) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                <div>
                    <label for="name" class="block font-medium mb-2">Nom</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                           class="input input-bordered w-full @error('name') input-error @enderror" required>
                    @error('name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="email" class="block font-medium mb-2">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                           class="input input-bordered w-full @error('email') input-error @enderror" required>
                    @error('email')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('dashboard.users.index') }}" class="btn">Annuler</a>
                    <button type="submit" class="btn btn-primary">Mettre a jour</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
