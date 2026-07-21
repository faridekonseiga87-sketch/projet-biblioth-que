<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lecteur;
use Illuminate\Http\Request;

class LecteurController extends Controller
{
    // Lister tous les lecteurs
    public function index()
    {
        $lecteurs = Lecteur::all();
        return response()->json($lecteurs);
    }

    // Enregistrer un nouveau lecteur (POST /api/lecteurs)
    public function store(Request $request)
    {
        // 1. Validation stricte correspondant aux formats de la vie réelle
        $request->validate([
            'cnib' => 'required|string|unique:lecteurs,cnib|regex:/^[A-Z][0-9]{8}$/',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:lecteurs,email', // Ajout de la validation email
            'structure' => 'required|string|max:255',
            'fonction' => 'required|string|max:255',
            'matricule' => 'required|string|unique:lecteurs,matricule',
            'telephone' => 'required|string|regex:/^(\+226)?[0-9]{8}$/',
            'status' => 'required|in:actif,suspendu',
            
        ], [
            'cnib.regex' => 'Le format de la CNIB doit être une lettre majuscule suivie de 8 chiffres (Ex: B12345678).',
            'cnib.unique' => 'Cette CNIB est déjà enregistrée dans le système.',
            'email.required' => 'L\'adresse email est obligatoire pour la connexion.',
            'email.email' => 'Veuillez fournir une adresse email valide.',
            'email.unique' => 'Cet email est déjà utilisé par un autre lecteur.',
            'telephone.regex' => 'Le numéro de téléphone doit comporter exactement 8 chiffres.',
            'matricule.unique' => 'Ce matricule existe déjà.',
        ]);

        // 2. Création du lecteur si la validation réussit
        $lecteur = Lecteur::create([
            'cnib' => strtoupper($request->cnib),
            'nom' => strtoupper($request->nom),
            'prenom' => ucwords(strtolower($request->prenom)),
            'email' => strtolower($request->email), // Enregistrement de l'email en minuscules
            'structure' => $request->structure,
            'fonction' => $request->fonction,
            'matricule' => $request->matricule,
            'telephone' => $request->telephone,
            'status' => $request->status,
            
        ]);

        return response()->json([
            'message' => 'Lecteur enregistré avec succès.',
            'data' => $lecteur
        ], 201);
    }

    // Mettre à jour un lecteur (PUT /api/lecteurs/{id})
    public function update(Request $request, $id)
    {
        $lecteur = Lecteur::findOrFail($id);

        $request->validate([
            'cnib' => 'required|string|regex:/^[A-Z][0-9]{8}$/|unique:lecteurs,cnib,' . $id,
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:lecteurs,email,' . $id, // Validation email en mode update (ignore l'ID actuel)
            'structure' => 'required|string|max:255',
            'fonction' => 'required|string|max:255',
            'matricule' => 'required|string|unique:lecteurs,matricule,' . $id,
            'telephone' => 'required|string|regex:/^(\+226)?[0-9]{8}$/',
            'status' => 'required|in:actif,suspendu',
            
        ], [
            'email.unique' => 'Cet email est déjà utilisé par un autre lecteur.',
        ]);

        $lecteur->update([
            'cnib' => strtoupper($request->cnib),
            'nom' => strtoupper($request->nom),
            'prenom' => ucwords(strtolower($request->prenom)),
            'email' => strtolower($request->email), // Mise à jour de l'email
            'structure' => $request->structure,
            'fonction' => $request->fonction,
            'matricule' => $request->matricule,
            'telephone' => $request->telephone,
            'status' => $request->status,
            
        ]);

        return response()->json([
            'message' => 'Lecteur mis à jour avec succès.',
            'data' => $lecteur
        ]);
    }

    // Supprimer un lecteur (DELETE /api/lecteurs/{id})
    public function destroy($id)
    {
        $lecteur = Lecteur::findOrFail($id);
        
        // Optionnel : Empêcher la suppression s'il a des emprunts en cours
        if ($lecteur->emprunts()->where('statut', 'en_cours')->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer ce lecteur car il a des emprunts en cours.'
            ], 422);
        }

        $lecteur->delete();

        return response()->json([
            'message' => 'Lecteur supprimé avec succès.'
        ]);
    }
}