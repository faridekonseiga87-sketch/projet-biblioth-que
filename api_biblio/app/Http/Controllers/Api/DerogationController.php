<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Derogation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DerogationController extends Controller
{
    public function index()
    {
        return response()->json(Derogation::with(['utilisateur', 'emprunt'])->get(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'utilisateur_id' => 'required|exists:users,id',
            'emprunt_id' => 'required|exists:emprunts,id',
            'motif' => 'required|string',
        ]);

        $derogation = Derogation::create([
            'utilisateur_id' => $validated['utilisateur_id'],
            'emprunt_id' => $validated['emprunt_id'],
            'motif' => $validated['motif'],
            'date_accordee' => Carbon::now(),
        ]);

        // Mettre à jour l'emprunt pour indiquer qu'une dérogation a été accordée
        $derogation->emprunt()->update(['derogation_accordee' => true]);

        return response()->json([
            'message' => 'Dérogation accordée avec succès !',
            'data' => $derogation
        ], 201);
    }

    public function show($id)
    {
        $derogation = Derogation::with(['utilisateur', 'emprunt'])->find($id);
        if (!$derogation) {
            return response()->json(['message' => 'Dérogation non trouvée'], 404);
        }
        return response()->json($derogation, 200);
    }

    public function destroy($id)
    {
        $derogation = Derogation::find($id);
        if (!$derogation) {
            return response()->json(['message' => 'Dérogation non trouvée'], 404);
        }
        $derogation->delete();
        return response()->json(['message' => 'Dérogation supprimée avec succès !'], 200);
    }
}