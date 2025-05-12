<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Gérer la connexion de l'apprenant.
     */
    public function login(Request $request)
    {
        Log::info('Tentative de connexion', $request->all());
        // Valider les données du formulaire
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        // Tenter de connecter l'utilisateur
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return response()->json(['message' => 'Connexion réussie !'], 200);
        }

        // Si la connexion échoue
        Log::warning('Échec de la connexion', $request->all());
        return response()->json(['message' => 'Identifiants incorrects.'], 401);
    }
}