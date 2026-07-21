<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Emprunt;
use App\Models\Ouvrage;
use App\Models\Lecteur;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EmpruntController extends Controller
{
    // 1. Lister tous les emprunts
    public function index()
    {
        $emprunts = Emprunt::with(['ouvrage', 'lecteur', 'utilisateur', 'sanction', 'derogation'])->get();
        return response()->json($emprunts, 200);
    }

    // 2. Enregistrer un nouvel emprunt (méthode correspondante à creerEmprunt)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ouvrage_id' => 'required|exists:_ouvrages,id',
            'lecteur_id' => 'required|exists:lecteurs,id',
            'utilisateur_id' => 'required|exists:users,id',
            'date_retour_prevue' => 'required|date|after:today',
        ]);

        // Vérifier si le lecteur est actif et n'a pas dépassé son quota
        $lecteur = Lecteur::find($validated['lecteur_id']);
        if ($lecteur->status !== 'actif') {
            return response()->json(['message' => 'Ce lecteur est suspendu, emprunt impossible.'], 403);
        }

        $empruntsActifsCount = Emprunt::where('lecteur_id', $lecteur->id)
            ->where('statut', 'en_cours')
            ->count();

        if ($empruntsActifsCount >= $lecteur->quota_emprunts) {
            return response()->json(['message' => 'Quota d’emprunts atteint pour ce lecteur.'], 400);
        }

        // Vérifier la disponibilité de l'ouvrage
        $ouvrage = Ouvrage::find($validated['ouvrage_id']);
        if ($ouvrage->quantite <= 0) {
            return response()->json(['message' => 'Cet ouvrage n’est plus en stock.'], 400);
        }

        // Création de l'emprunt
        $emprunt = Emprunt::create([
            'ouvrage_id' => $validated['ouvrage_id'],
            'lecteur_id' => $validated['lecteur_id'],
            'utilisateur_id' => $validated['utilisateur_id'],
            'date_emprunt' => Carbon::now(),
            'date_retour_prevue' => $validated['date_retour_prevue'],
            'statut' => 'en_cours',
            'prolongation' => false,
            'derogation_accordee' => false,
        ]);

        // Décrémenter la quantité de l'ouvrage
        $ouvrage->decrement('quantite');

        return response()->json([
            'message' => 'Emprunt enregistré avec succès !',
            'data' => $emprunt
        ], 201);
    }

    // 3. Afficher un emprunt spécifique
    public function show($id)
    {
        $emprunt = Emprunt::with(['ouvrage', 'lecteur', 'utilisateur', 'sanction', 'derogation'])->find($id);

        if (!$emprunt) {
            return response()->json(['message' => 'Emprunt non trouvé'], 404);
        }

        return response()->json($emprunt, 200);
    }

    // 4. Valider le retour d'un ouvrage (méthode validerRetour / restituer)
    public function validerRetour($id)
    {
        $emprunt = Emprunt::find($id);

        if (!$emprunt || $emprunt->statut === 'rendu') {
            return response()->json(['message' => 'Emprunt introuvable ou déjà restitué.'], 404);
        }

        $emprunt->update([
            'date_retour_effectif' => Carbon::now(),
            'statut' => 'rendu',
        ]);

        // Remettre en stock l'ouvrage
        $ouvrage = Ouvrage::find($emprunt->ouvrage_id);
        if ($ouvrage) {
            $ouvrage->increment('quantite');
        }

        return response()->json([
            'message' => 'Retour validé avec succès ! Restitution effectuée.',
            'data' => $emprunt
        ], 200);
    }

    // 5. Prolonger un prêt (méthode prolongerPret)
    public function prolongerPret(Request $request, $id)
    {
        $emprunt = Emprunt::find($id);

        if (!$emprunt || $emprunt->statut !== 'en_cours') {
            return response()->json(['message' => 'Cet emprunt ne peut pas être prolongé.'], 400);
        }

        if ($emprunt->prolongation) {
            return response()->json(['message' => 'Cet emprunt a déjà bénéficié d’une prolongation.'], 400);
        }

        $nouvelleDate = Carbon::parse($emprunt->date_retour_prevue)->addDays(7); // Prolongation de 7 jours par exemple

        $emprunt->update([
            'prolongation' => true,
            'date_prolongation' => Carbon::now(),
            'date_retour_prevue' => $nouvelleDate,
        ]);

        return response()->json([
            'message' => 'Prêt prolongé avec succès !',
            'data' => $emprunt
        ], 200);
    }

    public function destroy($id)
    {
        $emprunt = Emprunt::find($id);
        if (!$emprunt) {
            return response()->json(['message' => 'Emprunt non trouvé'], 404);
        }
        $emprunt->delete();
        return response()->json(['message' => 'Emprunt supprimé avec succès !'], 200);
    }
}