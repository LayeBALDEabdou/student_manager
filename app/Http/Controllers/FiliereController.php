<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use Illuminate\Http\Request;

class FiliereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $filieres = Filiere::with('etudiants')->get();
        return view('filieres.index', compact('filieres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('filieres.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:filieres,nom'
        ]);

        Filiere::create($request->all());

        return redirect()->route('filieres.index')->with('success', 'Filière créée avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $filiere = Filiere::findOrFail($id);

        if ($filiere->etudiants()->count() > 0) {
            return redirect()->route('filieres.index')->with('error', 'Impossible de supprimer une filière avec des étudiants');
        }

        $filiere->delete();

        return redirect()->route('filieres.index')->with('success', 'Filière supprimée avec succès');
    }
}
