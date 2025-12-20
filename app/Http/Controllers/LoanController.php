<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

use App\Models\Loan;
use App\Models\Book;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller;

class LoanController extends Controller
{

    public function index()
    {
        $loans = Loan::with(['student', 'book'])
            ->whereNull('return_date')
            ->whereHas('student', function ($q) {
                $q->where('role', '!=', 'admin');
            })
            ->latest()
            ->paginate(10);

        return view('dashboard.loans.index', compact('loans'));
    }


    public function create()
    {
        $students = User::where('role', '!=', 'admin')
            ->orderBy('name')
            ->get();
        $availableBooks = Book::where('is_available', true)->orderBy('title')->get();
        return view('dashboard.loans.create', compact('students', 'availableBooks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'student_id' => 'required|exists:users,id',
        ]);

        DB::transaction(function () use ($request) {

            $book = Book::find($request->book_id);

            if (!$book->is_available) {

                return back()->withErrors(['book_id' => 'Ce livre est déjà emprunté!'])->withInput(); // [cite: 86]
            }
            Loan::create([
                'book_id' => $request->book_id,
                'student_id' => $request->student_id,
                'loan_date' => now(),
            ]);
            $book->update(['is_available' => false]); // [cite: 94]
        });
        return redirect()->route('dashboard.loans.index')->with('success', 'Emprunt validé ! Le livre est maintenant indisponible.'); // [cite: 99, 102]
    }
    public function returnBook(Loan $loan)
    {
        if ($loan->return_date !== null) {
            return back()->withErrors(['La restitution de cet emprunt est déjà enregistrée.']);
        }
        DB::transaction(function () use ($loan) {
            $loan->update(['return_date' => now()]);
            $loan->book->update(['is_available' => true]);
        });
        return redirect()->route('dashboard.loans.index')->with('success', 'Restitution enregistrée ! Le livre est de nouveau disponible.');
    }
}
