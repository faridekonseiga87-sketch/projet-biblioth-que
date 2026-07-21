<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ouvrage;

class OuvrageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ouvrages = Ouvrage::with('categorie')->get();
        return response()->json($ouvrages, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'isbn' => 'required|string',
            'titre' => 'required|string',
            'auteur' => 'required|string',
            'code' => 'required|string',
            'quantite' => 'required|integer',
            'status' => 'required|string',
            'cote' => 'required|string',
            'categorie_id' => 'required|exists:categories,id',
            'type_document' => 'required|in:livre,memoire,article,autre', // Mis à jour
            'confidentialite' => 'required|in:public,interne,confidentiel', // Mis à jour
        ]);

        // Création de l'ouvrage
        $ouvrage = Ouvrage::create($validated);

        return response()->json([
            'message' => 'Ouvrage créé avec succès !',
            'data' => $ouvrage
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $ouvrage = Ouvrage::with('categorie')->find($id);

        if (!$ouvrage) {
            return response()->json(['message' => 'Ouvrage non trouvé'], 404);
        }

        return response()->json($ouvrage, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $ouvrage = Ouvrage::find($id);

        if (!$ouvrage) {
            return response()->json(['message' => 'Ouvrage non trouvé'], 404);
        }

        $ouvrage->update($request->all());

        return response()->json([
            'message' => 'Ouvrage mis à jour avec succès !',
            'data' => $ouvrage
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $ouvrage = Ouvrage::find($id);

        if (!$ouvrage) {
            return response()->json(['message' => 'Ouvrage non trouvé'], 404);
        }

        $ouvrage->delete();

        return response()->json(['message' => 'Ouvrage supprimé avec succès !'], 200);
    }
}
