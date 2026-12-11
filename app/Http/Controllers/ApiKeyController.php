<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ApiKeyController extends Controller
{
    // Liste des clés de l'utilisateur connecté
    public function index(Request $request)
    {
        return Inertia::render('ApiKey/Index', [
            'apiKeys' => $request->user()->apiKeys()->latest()->get(),
        ]);
    }

    // Création d'une clé
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        // La vraie clé : une chaîne aléatoire
        $plainKey = Str::random(40);

        ApiKey::create([
            'uuid' => 'key-' . Str::uuid(),
            'user_id' => $request->user()->id,
            'name' => $request->name,
            // BONUS : on stocke seulement la version hashée
            'key' => hash('sha256', $plainKey),
        ]);

        // BONUS : on renvoie la vraie clé UNE seule fois (message flash)
        return redirect()->route('api-keys.index')->with('newKey', $plainKey);
    }

    // Formulaire de modification du nom
    public function edit(Request $request, ApiKey $apiKey)
    {
        abort_if($apiKey->user_id !== $request->user()->id, 403);

        return Inertia::render('ApiKey/Edit', [
            'apiKey' => $apiKey,
        ]);
    }

    // Enregistrement du nouveau nom
    public function update(Request $request, ApiKey $apiKey)
    {
        abort_if($apiKey->user_id !== $request->user()->id, 403);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $apiKey->name = $request->name;
        $apiKey->save();

        return redirect()->route('api-keys.index');
    }

    // Suppression
    public function destroy(Request $request, ApiKey $apiKey)
    {
        abort_if($apiKey->user_id !== $request->user()->id, 403);

        $apiKey->delete();

        return redirect()->route('api-keys.index');
    }
}