<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Carbon\Carbon;

class NotificationController extends Controller
{
    public function index()
    {
        return response()->json(Notification::with('lecteur')->get(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lecteur_id' => 'required|exists:lecteurs,id',
            'titre' => 'required|string',
            'message' => 'required|string',
            'type' => 'required|in:email,systeme',
        ]);

        $notification = Notification::create([
            'lecteur_id' => $validated['lecteur_id'],
            'titre' => $validated['titre'],
            'message' => $validated['message'],
            'type' => $validated['type'],
            'lu' => false,
            'date_envoi' => Carbon::now(),
        ]);

        return response()->json([
            'message' => 'Notification envoyée avec succès !',
            'data' => $notification
        ], 201);
    }

    public function show($id)
    {
        $notification = Notification::with('lecteur')->find($id);
        if (!$notification) {
            return response()->json(['message' => 'Notification non trouvée'], 404);
        }
        return response()->json($notification, 200);
    }

    // Marquer comme lue
    public function marquerCommeLu($id)
    {
        $notification = Notification::find($id);
        if (!$notification) {
            return response()->json(['message' => 'Notification non trouvée'], 404);
        }

        $notification->update(['lu' => true]);

        return response()->json([
            'message' => 'Notification marquée comme lue.',
            'data' => $notification
        ], 200);
    }

    public function destroy($id)
    {
        $notification = Notification::find($id);
        if (!$notification) {
            return response()->json(['message' => 'Notification non trouvée'], 404);
        }
        $notification->delete();
        return response()->json(['message' => 'Notification supprimée avec succès !'], 200);
    }
}