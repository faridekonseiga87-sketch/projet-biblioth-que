<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lecteur;

class LecteurSeeder extends Seeder
{
    public function run(): void
    {
        Lecteur::create([
            'cnib' => 'B12345678',
            'nom' => 'OUEDRAOGO',
            'prenom' => 'Jean',
            'email' => 'jean.ouedraogo@example.com',
            'structure' => 'Ministère de la Justice',
            'fonction' => 'Agent',
            'matricule' => '1234U',
            'telephone' => '70000000',
            'status' => 'actif',
        ]);

        Lecteur::create([
            'cnib' => 'A87654321',
            'nom' => 'SAWADOGO',
            'prenom' => 'Aïcha',
            'email' => 'aicha.sawadogo@example.com',
            'structure' => 'Université Thomas Sankara',
            'fonction' => 'Étudiante',
            'matricule' => '5678U',
            'telephone' => '71000000',
            'status' => 'actif',
        ]);
    }
}