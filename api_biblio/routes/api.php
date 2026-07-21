<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Importation de tous vos contrôleurs API
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\OuvrageController;
use App\Http\Controllers\Api\LecteurController;
use App\Http\Controllers\Api\EmpruntController;
use App\Http\Controllers\Api\CategorieController;
use App\Http\Controllers\Api\AuteurController;
use App\Http\Controllers\Api\SanctionController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\DerogationController;
use App\Http\Controllers\Api\HistoriqueActionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Ici sont enregistrées toutes les routes API de votre application.
| Ces routes sont automatiquement préfixées par "/api".
|
*/

// Route de test pour l'utilisateur authentifié (si vous utilisez Sanctum plus tard)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
// Route pour les utilisateurs
Route::apiResource('users', UserController::class);

// 1. Ouvrages
Route::apiResource('ouvrages', OuvrageController::class);

// 2. Lecteurs
Route::apiResource('lecteurs', LecteurController::class);

// 3. Emprunts (avec routes personnalisées pour les actions métier)
Route::apiResource('emprunts', EmpruntController::class);
Route::patch('emprunts/{id}/retour', [EmpruntController::class, 'validerRetour']);
Route::patch('emprunts/{id}/prolonger', [EmpruntController::class, 'prolongerPret']);

// 4. Catégories
Route::apiResource('categories', CategorieController::class);

// 5. Auteurs
Route::apiResource('auteurs', AuteurController::class);

// 6. Sanctions (avec route personnalisée pour lever la sanction)
Route::apiResource('sanctions', SanctionController::class);
Route::patch('sanctions/{id}/lever', [SanctionController::class, 'leverSanction']);

// 7. Notifications (avec route personnalisée pour marquer comme lu)
Route::apiResource('notifications', NotificationController::class);
Route::patch('notifications/{id}/lire', [NotificationController::class, 'marquerCommeLu']);

// 8. Dérogations
Route::apiResource('derogations', DerogationController::class);

// 9. Historique / Logs d'actions
Route::apiResource('historique-actions', HistoriqueActionController::class);