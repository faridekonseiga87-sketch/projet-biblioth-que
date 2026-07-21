<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categorie;

class CategorieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Categorie::create([
            'code' => 'INFO01',
            'libelle' => 'Informatique',
            'description' => 'Livres et documents sur le développement et les réseaux'
        ]);

        Categorie::create([
            'code' => 'DROIT01',
            'libelle' => 'Droit',
            'description' => 'Ouvrages juridiques et codes pénaux'
        ]);

        Categorie::create([
            'code' => 'SCI01',
            'libelle' => 'Sciences',
            'description' => 'Mathématiques, physique et chimie'
        ]);
    }
}