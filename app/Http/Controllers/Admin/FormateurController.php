<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class FormateurController extends Controller
{
    /**
     * Affiche la liste des formateurs
     */
    public function index()
    {
        $formateurs = User::where('role', 'Formateur')->get();
        return view('pages.formateurs.index', compact('formateurs'));
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        return view('pages.formateurs.create');
    }

    /**
     * Enregistre un nouveau formateur
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
        ]);

        $formateur = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'Formateur',
            'isActive' => true, // Actif par défaut
        ]);

        return redirect()->route('pages.formateurs.index')
            ->with('success', 'Formateur créé avec succès. Donnez-lui ces identifiants pour qu\'il complète son profil.');
    }

    /**
     * Affiche les détails d'un formateur
     */
    public function show($id)
    {
        $formateur = User::findOrFail($id);
        return view('pages.formateurs.show', compact('formateur'));
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit($id)
    {
        $formateur = User::findOrFail($id);
        return view('pages.formateurs.edit', compact('formateur'));
    }

    /**
     * Met à jour le formateur
     */
    public function update(Request $request, $id)
{
    $formateur = User::findOrFail($id);

    // Validation spécifique pour l'admin
    if (auth()->user()->role === 'Admin') {
        $request->validate([
            'email' => 'required|email|unique:users,email,'.$formateur->id,
            'password' => 'sometimes|nullable|min:8',
        ]);

        $data = $request->only(['email']);
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $formateur->update($data);
    } 
    // Validation pour le formateur lui-même
    else {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'telephone' => 'sometimes|nullable',
            'biographie' => 'sometimes|nullable',
            'photo' => 'sometimes|image|max:2048',
        ]);

        $data = $request->except(['email', 'password', 'photo']);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('profiles', 'public');
            $data['photo'] = $path;
        }

        $formateur->update($data);
    }

    return redirect()->back()->with('success', 'Profil mis à jour avec succès');
}

    /**
     * Supprime un formateur
     */
    public function destroy($id)
    {
        $formateur = User::findOrFail($id);
        $formateur->delete();

        return redirect()->route('pages.formateurs.index')
            ->with('success', 'Formateur supprimé avec succès');
    }
}