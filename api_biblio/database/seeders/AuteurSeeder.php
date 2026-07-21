<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Auteur;

class AuteurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Auteur::firstOrCreate(
            ['nom' => 'Ministère'],
            [
                'prenom' => 'de la Justice',
                'biographie' => 'Institution gouvernementale chargée de l application de la loi et de la régulation judiciaire.'
            ]
        );

        // Vous pouvez ajouter d'autres auteurs de test si nécessaire :
        Auteur::firstOrCreate(
            ['nom' => 'Hugo'],
            [
                'prenom' => 'Victor',
                'biographie' => 'Écrivain, poète et dramaturge romantique français.'
            ]
        );
    }
}