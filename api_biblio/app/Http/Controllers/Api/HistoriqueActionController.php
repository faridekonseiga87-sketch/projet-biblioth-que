<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HistoriqueAction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HistoriqueActionController extends Controller
{
    public function index()
    {
        return response()->json(HistoriqueAction::with('utilisateur')->orderBy('date_action', 'desc')->get(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'utilisateur_id' => 'required|exists:users,id',
            'action' => 'required|string',
            'table_concernee' => 'required|string',
            'id_enregistrement' => 'required|integer',
            'details' => 'required|array', // Attendu sous format JSON/Array
        ]);

        $historique = HistoriqueAction::create([
            'utilisateur_id' => $validated['utilisateur_id'],
            'action' => $validated['action'],
            'table_concernee' => $validated['table_concernee'],
            'id_enregistrement' => $validated['id_enregistrement'],
            'details' => $validated['details'],
            'date_action' => Carbon::now(),
            'adresse_ip' => $request->ip(),
        ]);

        return response()->json([
            'message' => 'Log enregistré avec succès !',
            'data' => $historique
        ], 201);
    }

    public function show($id)
    {
        $historique = HistoriqueAction::with('utilisateur')->find($id);
        if (!$historique) {
            return response()->json(['message' => 'Historique non trouvé'], 404);
        }
        return response()->json($historique, 200);
    }

    public function destroy($id)
    {
        $historique = HistoriqueAction::find($id);
        if (!$historique) {
            return response()->json(['message' => 'Historique non trouvé'], 404);
        }
        $historique->delete();
        return response()->json(['message' => 'Historique supprimé avec succès !'], 200);
    }
}