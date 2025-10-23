<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaiementController extends Controller
{
    /** Display a listing of the payments. */
    public function index()
    {
        return view('paiements.index');
    }

    public function create()
    {
        return view('paiements.create');
    }

    public function store(Request $request)
    {
        // Minimal placeholder: validate and pretend to store
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        return redirect()->route('paiements.index')->with('success', 'Paiement enregistré (placeholder).');
    }

    public function show($id)
    {
        return view('paiements.show', ['id' => $id]);
    }

    public function edit($id)
    {
        return view('paiements.edit', ['id' => $id]);
    }

    public function update(Request $request, $id)
    {
        // placeholder
        return redirect()->route('paiements.index')->with('success', 'Paiement mis à jour (placeholder).');
    }

    public function destroy($id)
    {
        return redirect()->route('paiements.index')->with('success', 'Paiement supprimé (placeholder).');
    }
}
