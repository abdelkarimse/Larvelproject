<x-layouts.app >
    <div class="px-6 py-8 max-w-3xl mx-auto">
        <div class="bg-base-100 shadow rounded-lg p-6">
            <form action="{{ route('dashboard.loans.store') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label for="book_id" class="block font-medium mb-2">Livre</label>
                    <select name="book_id" id="book_id" class="select select-bordered w-full" required>
                        <option value="" disabled selected>Choisir un livre</option>
                        @foreach ($availableBooks as $book)
                            <option value="{{ $book->id }}">{{ $book->title }} par {{ $book->author }}</option>
                        @endforeach
                    </select>
                    @error('book_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="student_id" class="block font-medium mb-2">Emprunteur</label>
                    <select name="student_id" id="student_id" class="select select-bordered w-full" required>
                        <option value="" disabled selected>Choisir un emprunteur</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->email }})</option>
                        @endforeach
                    </select>
                    @error('student_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('dashboard.loans.index') }}" class="btn">Annuler</a>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
