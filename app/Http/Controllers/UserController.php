<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Store;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Benutzerliste anzeigen.
     */
    public function index()
    {
        $users = User::with('store')->paginate(10); // falls Store zugeordnet
        return view('users.index', compact('users'));
    }

    /**
     * Benutzerbearbeitung anzeigen.
     */
    public function edit(User $user)
    {
        $stores = Store::all();
        return view('users.edit', compact('user', 'stores'));
    }

    /**
     * Benutzer speichern.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'store_id' => 'nullable|exists:stores,id',
        ]);

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'Benutzer aktualisiert.');
    }
}
