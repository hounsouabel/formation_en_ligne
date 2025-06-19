<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Apprenant;

class AuthController extends Controller
{
    /**
     * Authentification pour apprenants et utilisateurs classiques.
     */
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required|string|min:6',
    ]);

    // 1. Apprenant ?
    $apprenant = \App\Models\Apprenant::where('email', $credentials['email'])->first();
    if ($apprenant && \Hash::check($credentials['password'], $apprenant->password)) {
        if (method_exists($apprenant, 'hasRole') && $apprenant->hasRole('Apprenant')) {
            Auth::login($apprenant);
            return response()->json([
                'message' => 'Connexion réussie !',
                'role' => 'apprenant',
                'redirect_url' => '/formation',
            ], 200);
        } else {
            return response()->json([
                'message' => "Vous n'avez pas le rôle apprenant.",
            ], 403);
        }
    }

    // 2. User classique/Formateur/Admin
    $user = \App\Models\User::where('email', $credentials['email'])->first();
    if ($user && \Hash::check($credentials['password'], $user->password)) {

        // Administrateur
        if (method_exists($user, 'hasRole') && $user->hasRole('Administrateur')) {
            Auth::login($user);
            return response()->json([
                'message' => 'Connexion réussie !',
                'role' => 'administrateur',
                'redirect_url' => '/dashboard-admin',
            ], 200);
        }

        // → Refusé ou en attente
        if ($user->formateur_status === 'pending') {
            return response()->json([
                'message' => 'Votre demande est en attente de validation.',
            ], 403);
        }
        if ($user->formateur_status === 'rejected') {
            return response()->json([
                'message' => 'Votre demande a été refusée.',
            ], 403);
        }
        // → Accepté mais pas encore validé via code = redirection vers code
        if ($user->formateur_status === 'approved' && !(method_exists($user, 'hasRole') && $user->hasRole('Formateur'))) {
            // Ne connecte PAS l'utilisateur ici
            return response()->json([
                'message' => 'Veuillez valider votre code de vérification.',
                'role' => 'pending_formateur',
                'redirect_url' => '/saisir-code',
            ], 200);
        }
        // Le formateur a validé le code ET a déjà le rôle "Formateur"
        if (method_exists($user, 'hasRole') && $user->hasRole('Formateur')) {
            Auth::login($user);
            return response()->json([
                'message' => 'Connexion réussie !',
                'role' => 'formateur',
                'redirect_url' => '/dashboard-trainer',
            ], 200);
        }
        // Cas limite, profil sans rôle ou incohérent
        return response()->json([
            'message' => "Votre compte n'est pas autorisé à se connecter ici.",
        ], 403);
    }

    // Mauvais identifiants
    return response()->json([
        'message' => 'Identifiants invalides.',
    ], 401);
}


public function verifyCode(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'code' => 'required|string',
    ]);

    $user = \App\Models\User::where('email', $request->email)
        ->where('formateur_status', 'approved')
        ->where('verification_code', $request->code)
        ->first();

    if ($user) {
        // Assigne le rôle formateur et connecte l'utilisateur
        if (method_exists($user, 'assignRole')) {
            $user->assignRole('Formateur');
        }
        Auth::login($user);
        $user->verification_code = null;
        $user->save();
        return response()->json([
            'message' => 'Code vérifié, accès autorisé.',
            'redirect_url' => '/dashboard-trainer'
        ], 200);
    }

    return response()->json(['message' => 'Code incorrect ou expiré.'], 401);
}

}