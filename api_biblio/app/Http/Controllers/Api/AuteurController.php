<?php

namespace App\Http\Controllers;

use App\Models\Auteur;
use Illuminate\Http\Request;

class AuteurController extends Controller
{
    /**
     * Afficher la liste de tous les auteurs (avec leurs ouvrages optionnellement).
     */
    public function index()
    {
        $auteurs = Auteur::with('ouvrages')->get();
        return response()->json([
            'success' => true,
            'data' => $auteurs
        ], 200);
    }

    /**
     * Enregistrer un nouvel auteur.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'biographie' => 'required|string',
        ]);

        $auteur = Auteur::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Auteur créé avec succès.',
            'data' => $auteur
        ], 201);
    }

    /**
     * Afficher un auteur spécifique avec ses ouvrages.
     */
    public function show($id)
    {
        $auteur = Auteur::with('ouvrages')->find($id);

        if (!$auteur) {
            return response()->json([
                'success' => false,
                'message' => 'Auteur non trouvé.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $auteur
        ], 200);
    }

    /**
     * Mettre à jour un auteur existant.
     */
    public function update(Request $request, $id)
    {
        $auteur = Auteur::find($id);

        if (!$auteur) {
            return response()->json([
                'success' => false,
                'message' => 'Auteur non trouvé.'
            ], 404);
        }

        $validated = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'prenom' => 'sometimes|required|string|max:255',
            'biographie' => 'sometimes|required|string',
        ]);

        $auteur->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Auteur mis à jour avec succès.',
            'data' => $auteur
        ], 200);
    }

    /**
     * Supprimer un auteur.
     */
    public function destroy($id)
    {
        $auteur = Auteur::find($id);

        if (!$auteur) {
            return response()->json([
                'success' => false,
                'message' => 'Auteur non trouvé.'
            ], 404);
        }

        $auteur->delete();

        return response()->json([
            'success' => true,
            'message' => 'Auteur supprimé avec succès.'
        ], 200);
    }
}