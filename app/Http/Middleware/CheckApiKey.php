<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Le header x-api-key est-il présent ?
        $plainKey = $request->header('x-api-key');

        if (! $plainKey) {
            return response()->json(['message' => 'Clé API manquante'], 401);
        }

        // 2. Correspond-il à une clé existante ? (on compare les hash)
        $apiKey = ApiKey::where('key', hash('sha256', $plainKey))->first();

        if (! $apiKey) {
            return response()->json(['message' => 'Clé API invalide'], 401);
        }

        // 3. On récupère le user de la clé : $request->user() le renverra
        $request->setUserResolver(fn () => $apiKey->user);

        return $next($request);
    }
}