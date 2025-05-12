<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Enregistrer un nouvel apprenant.
     */
    public function register(Request $request)
    {
        // Valider les données du formulaire
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'motdepasse' => 'required|string|min:6',
        ]);

        // Créer un nouvel utilisateur
        $user = User::create([
            'nom' => $validatedData['nom'],
            'prenom' => $validatedData['prenom'],
            'email' => $validatedData['email'],
            'telephone' => $validatedData['phone'],
            'password' => bcrypt($validatedData['motdepasse']),
            'isActive' => false, // Par défaut, l'utilisateur n'est pas actif
        ]);

        return response()->json(['message' => 'Inscription réussie !'], 201);
    }

    /**
     * Récupérer la liste des apprenants.
     */
    public function listApprenants()
    {
        $apprenants = User::where('isActive', false)->get(['nom', 'prenom', 'email', 'telephone']);
        return view('pages.apprenants.index', compact('apprenants'));
    }
}