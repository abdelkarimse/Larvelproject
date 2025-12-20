<x-layouts.app
>
    <div class="px-6 py-8 max-w-3xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold">Modifier le livre</h1>
            <a href="{{ route('dashboard.books.index') }}" class="btn">Retour</a>
        </div>

        <div class="bg-base-100 shadow rounded-lg p-6">
            <form action="{{ route('dashboard.books.update', $book) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-semibold mb-2" for="title">Titre *</label>
                    <input id="title" name="title" type="text" value="{{ old('title', $book->title) }}" required
                        class="input input-bordered w-full" />
                    @error('title')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-semibold mb-2" for="author">Auteur *</label>
                    <input id="author" name="author" type="text" value="{{ old('author', $book->author) }}" required
                        class="input input-bordered w-full" />
                    @error('author')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-semibold mb-2" for="genre">Genre</label>
                    <input id="genre" name="genre" type="text" value="{{ old('genre', $book->genre) }}"
                        class="input input-bordered w-full" />
                    @error('genre')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-semibold mb-2" for="publication_year">Annee de publication</label>
                    <input id="publication_year" name="publication_year" type="number" min="0"
                        value="{{ old('publication_year', $book->publication_year) }}" class="input input-bordered w-full" />
                    @error('publication_year')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>


                <div class="flex justify-end space-x-3">
                    <a href="{{ route('dashboard.books.index') }}" class="btn">Annuler</a>
                    <button type="submit" class="btn btn-primary">Mettre a jour</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
