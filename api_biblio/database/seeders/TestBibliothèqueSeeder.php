<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ouvrage;
use App\Models\Lecteur;
use App\Models\Emprunt;
use App\Models\Sanction;
use App\Models\Categorie;
use App\Models\Auteur;
use Carbon\Carbon;

class TestBibliothèqueSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Créer une catégorie et un auteur par défaut si nécessaire
        $categorie = Categorie::firstOrCreate(
            ['libelle' => 'Droit et Législation'],
            [
                'code' => 'DROIT-01',
                'description' => 'Ouvrages relatifs au droit, lois et procédures pénales.'
            ]
        );
        $auteur = Auteur::firstOrCreate(
            ['nom' => 'Ministère'],
            [
                'prenom' => 'de la Justice',
                'biographie' => 'Institution gouvernementale chargée de l application de la loi et de la régulation judiciaire.'
            ]
        );

        // 2. Créer des ouvrages de test (avec les champs 'type_document' et 'confidentialite')
        $ouvrage1 = Ouvrage::firstOrCreate(
            ['isbn' => '978-2-10-000001-1'],
            [
                'titre' => 'Code Pénal et Procédure Pénale',
                'code' => 'MINJUS-CP-01',
                'cote' => '348.02 MIN',
                'quantite' => 5,
                'type_document' => 'livre',
                'confidentialite' => 'public',
                'categorie_id' => $categorie->id,
                'auteur_id' => $auteur->id,
            ]
        );

        $ouvrage2 = Ouvrage::firstOrCreate(
            ['isbn' => '978-2-10-000002-2'],
            [
                'titre' => 'Architecture des Réseaux Informatiques',
                'code' => 'INFO-RES-02',
                'cote' => '004.6 RES',
                'quantite' => 3,
                'type_document' => 'livre',
                'confidentialite' => 'public',
                'categorie_id' => $categorie->id,
                'auteur_id' => $auteur->id,
            ]
        );

        // 3. Créer des lecteurs de test
        $lecteur1 = Lecteur::firstOrCreate(
            ['matricule' => '5678U'],
            [
                'nom' => 'AWADOGO',
                'prenom' => 'Aïcha',
                'email' => 'aicha.awadogo@biblio.com',
                'telephone' => '70112233',
                'status' => 'actif',
            ]
        );

        // 4. Créer un emprunt en cours (en retard pour tester les sanctions)
        $emprunt = Emprunt::firstOrCreate(
            [
                'ouvrage_id' => $ouvrage1->id,
                'lecteur_id' => $lecteur1->id,
            ],
            [
                'utilisateur_id' => 1,
                'date_emprunt' => Carbon::now()->subDays(20)->format('Y-m-d'),
                'date_retour_prevue' => Carbon::now()->subDays(6)->format('Y-m-d'),
                'statut' => 'en_cours',
            ]
        );

        // 5. Créer une sanction associée à cet emprunt en retard
        Sanction::firstOrCreate(
            ['emprunt_id' => $emprunt->id],
            [
                'motif' => 'Retard de restitution de l’ouvrage (Code Pénal)',
                'date_debut' => Carbon::now()->subDays(6)->format('Y-m-d'),
                'date_fin_prevue' => Carbon::now()->addDays(10)->format('Y-m-d'),
                'statut_sanction' => 'en_cours',
            ]
        );
    }
}