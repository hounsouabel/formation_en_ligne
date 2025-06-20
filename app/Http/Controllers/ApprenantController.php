<?php

namespace App\Http\Controllers;

use App\Models\Apprenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class ApprenantController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:apprenants,email',
            'telephone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'message' => 'Erreur de validation.'
            ], 422);
        }

        // Création de l'apprenant avec hash du mot de passe
        $apprenant = Apprenant::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'password' => Hash::make($request->password), // <-- Utilise bien 'password'
        ]);

        // Assigner le rôle "Apprenant" (Spatie)
        if (Role::where('name', 'Apprenant')->exists()) {
            $apprenant->assignRole('Apprenant');
        }

        // Connexion automatique après inscription (optionnel)
        Auth::login($apprenant);

        // Réponse API pour le front (Vue.js)
        return response()->json([
            'message' => 'Inscription réussie !',
            'role' => 'apprenant',
            'redirect_url' => '/formation',
        ], 201);
    }

    public function index()
    {
        $apprenants = Apprenant::select('nom', 'prenom', 'email', 'telephone')->get();
        return view('pages.apprenants.index', compact('apprenants'));
    }
}