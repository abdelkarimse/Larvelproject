<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(): View
    {
        $books = Book::query()
            ->orderBy('title')
            ->paginate(10);

        return view('dashboard.books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('dashboard.books.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publication_year' => ['nullable', 'integer', 'min:0'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $data['is_available'] = $request->boolean('is_available', true);

        Book::create($data);

        return redirect()
            ->route('dashboard.books.index')
            ->with('success', true)
            ->with('message', 'Le livre a ete ajoute avec succes.');
        }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book): View
    {
        return view('dashboard.books.edit', compact('book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publication_year' => ['nullable', 'integer', 'min:0'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $data['is_available'] = $request->boolean('is_available');

        $book->update($data);
        return redirect()
            ->route('dashboard.books.index')
            ->with('success', true)
            ->with('message', 'Le livre a ete mis a jour avec succes.');
    }

    /**
     * Remove the specified resource from storage.
     */
        public function destroy(Book $book): RedirectResponse
        {
            $hasActiveLoan = $book->loans()
                ->whereNull('return_date')
                ->exists();

            if ($hasActiveLoan) {
                return redirect()
                    ->route('dashboard.books.index')
                    ->with('error', true)
                    ->with('message', 'Le livre ne peut pas etre supprime car il est actuellement emprunte.');
            }

            $book->delete();

            return redirect()
                ->route('dashboard.books.index')
                ->with('success', true)
                ->with('message', 'Le livre a ete supprime avec succes.');
        }
}
