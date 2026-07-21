<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sanction;
use Illuminate\Http\Request;

class SanctionController extends Controller
{
    // Afficher la liste de toutes les sanctions
    public function index()
    {
        return response()->json(Sanction::with(['emprunt.ouvrage', 'emprunt.lecteur'])->get(), 200);
    }

    // Enregistrer une nouvelle sanction
    public function store(Request $request)
    {
        $validated = $request->validate([
            'emprunt_id' => 'required|exists:_emprunt,id',
            'motif' => 'required|string',
            'date_debut' => 'required|date',
            'date_fin_prevue' => 'required|date|after_or_equal:date_debut',
        ]);

        $validated['statut_sanction'] = 'en_cours';

        $sanction = Sanction::create($validated);

        return response()->json([
            'message' => 'Sanction enregistrée avec succès.',
            'data' => $sanction
        ], 201);
    }

    // Afficher une sanction spécifique
    public function show($id)
    {
        $sanction = Sanction::with(['emprunt.ouvrage', 'emprunt.lecteur'])->findOrFail($id);
        return response()->json($sanction, 200);
    }

    // Mettre à jour une sanction
    public function update(Request $request, $id)
    {
        $sanction = Sanction::findOrFail($id);

        $sanction->update($request->all());

        return response()->json([
            'message' => 'Sanction mise à jour avec succès.',
            'data' => $sanction
        ], 200);
    }

    // Action métier : Lever la sanction
    public function leverSanction($id)
    {
        $sanction = Sanction::findOrFail($id);

        $sanction->update([
            'statut_sanction' => 'levee'
        ]);

        return response()->json([
            'message' => 'Sanction levée avec succès.',
            'data' => $sanction
        ], 200);
    }

    // Supprimer une sanction
    public function destroy($id)
    {
        $sanction = Sanction::findOrFail($id);
        $sanction->delete();

        return response()->json([
            'message' => 'Sanction supprimée avec succès.'
        ], 200);
    }
}