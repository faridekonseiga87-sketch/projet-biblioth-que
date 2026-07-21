<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index()
    {
        return response()->json(Categorie::with('ouvrages')->get(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'libelle' => 'required|string',
            'code' => 'required|string|unique:categories,code',
            'description' => 'required|string',
        ]);

        $categorie = Categorie::create($validated);

        return response()->json([
            'message' => 'Catégorie créée avec succès !',
            'data' => $categorie
        ], 201);
    }

    public function show($id)
    {
        $categorie = Categorie::with('ouvrages')->find($id);
        if (!$categorie) {
            return response()->json(['message' => 'Catégorie non trouvée'], 404);
        }
        return response()->json($categorie, 200);
    }

    public function update(Request $request, $id)
    {
        $categorie = Categorie::find($id);
        if (!$categorie) {
            return response()->json(['message' => 'Catégorie non trouvée'], 404);
        }

        $categorie->update($request->all());

        return response()->json([
            'message' => 'Catégorie mise à jour avec succès !',
            'data' => $categorie
        ], 200);
    }

    public function destroy($id)
    {
        $categorie = Categorie::find($id);
        if (!$categorie) {
            return response()->json(['message' => 'Catégorie non trouvée'], 404);
        }
        $categorie->delete();
        return response()->json(['message' => 'Catégorie supprimée avec succès !'], 200);
    }
}