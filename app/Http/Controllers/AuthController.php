<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    /**
     * Gérer la connexion de l'utilisateur.
     */
    public function login(Request $request)
    {
        // Valider les données du formulaire
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ], [
            'email.required' => 'L\'adresse e-mail est obligatoire.',
            'email.email' => 'L\'adresse e-mail doit être valide.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caractères.',
        ]);

        // Tenter de connecter l'utilisateur
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Vérifie le rôle de l'utilisateur (Spatie)
            $role = method_exists($user, 'getRoleNames') ? $user->getRoleNames()->first() : null;

            // Redirection selon le rôle
            if (strtolower($role) === 'formateur') {
    $redirect = '/dashboard-trainer';
} elseif (strtolower($role) === 'admin') {
    $redirect = '/dashboard-admin';
} else {
    $redirect = '/home';
}

return response()->json([
    'message' => 'Connexion réussie !',
    'user' => $user,
    'role' => strtolower($role), // <-- renvoie toujours en minuscule
    'redirect_url' => $redirect,
], 200);
        }

        // Si la connexion échoue
        return response()->json([
            'message' => 'Identifiants incorrects. Veuillez vérifier votre email et votre mot de passe.',
        ], 401);
    }

    /**
     * Déconnexion de l'utilisateur.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Déconnexion réussie.'], 200);
    }
}