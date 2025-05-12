<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Enregistrer un nouvel utilisateur via API.
     */
    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'motdepasse' => 'required|string|min:6|confirmed', // Utilisation de "confirmed" pour vérifier le mot de passe
        ], [
            'email.unique' => 'Cet email est déjà utilisé.',
            'motdepasse.confirmed' => 'Les mots de passe ne correspondent pas.',
        ]);

        $user = User::create([
            'nom' => $validatedData['nom'],
            'prenom' => $validatedData['prenom'],
            'email' => $validatedData['email'],
            'telephone' => $validatedData['phone'],
            'password' => Hash::make($validatedData['motdepasse']),
            'isActive' => false,
        ]);

        return response()->json([
            'message' => 'Inscription réussie !',
            'user' => $user,
        ], 201);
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