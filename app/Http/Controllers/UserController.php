<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class UserController  extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
                $users = User::query()
                ->where('role', '!=', 'admin')
            ->orderBy('name')
            ->paginate(10);

        return view('dashboard.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);
        $data['role'] = 'user';

        if(User::where('email', $data['email'])->exists()) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['email' => 'Un utilisateur avec cet email existe déjà.']);
        }
        User::create($data);
        return redirect()
            ->route('dashboard.users.index')
            ->with('success', true)
            ->with('message', 'L\'utilisateur a été ajouté avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
                return view('dashboard.users.edit');

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);


        $user = User::findOrFail($id);
        $user->update($data);

        return redirect()
            ->route('dashboard.users.index')
            ->with('success', true)
            ->with('message', 'L\'utilisateur a été mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()
            ->route('dashboard.users.index')
            ->with('success', true)
            ->with('message', 'L\'utilisateur a été supprimé avec succès.');
    }
}
