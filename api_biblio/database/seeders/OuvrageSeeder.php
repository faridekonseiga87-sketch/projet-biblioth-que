<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ouvrage;
use App\Models\Categorie;

class OuvrageSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. S'assurer qu'il y a au moins une catégorie pour éviter les erreurs de liaison
        $categorieDroit = Categorie::firstOrCreate(
            ['libelle' => 'Droit Pénal'], 
            ['code' => 'CAT666', 'description' => 'Ouvrages de droit pénal et procédure']
        );

        $categorieInfo = Categorie::firstOrCreate(
            ['libelle' => 'Informatique'], 
            ['code' => 'INFO01', 'description' => 'Livres et réseaux']
        );

        // 2. Création des ouvrages de test
        Ouvrage::create([
            'isbn' => '978-2-9123-4567-9',
            'titre' => 'Code Pénal et Procédure Pénale',
            'code' => 'MINJUS-CP-01',
            'quantite' => 5,
            'status' => 'disponible',
            'cote' => '348.02 MIN',
            'type_document' => 'livre',
            'confidentialite' => 'public',
            'categorie_id' => $categorieDroit->id,
            'auteur_id' => 1,
        ]);

        Ouvrage::create([
            'isbn' => '978-2-1234-5678-0',
            'titre' => 'Architecture des Réseaux Informatiques',
            'code' => 'INFO-RES-02',
            'quantite' => 3,
            'status' => 'disponible',
            'cote' => '004.6 JEA',
            'type_document' => 'livre',
            'confidentialite' => 'interne',
            'categorie_id' => $categorieInfo->id,
            'auteur_id' => 1,
        ]);
    }
}
