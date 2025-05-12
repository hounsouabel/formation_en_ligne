<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class FormateurController extends Controller
{
    /**
     * Enregistrer un formateur.
     */
    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'telephone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6|confirmed',
            'domaines' => 'required|string',
        ], [
            'email.unique' => 'Cet email est déjà utilisé.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
        ]);

        $formateur = User::create([
            'nom' => $validatedData['nom'],
            'prenom' => $validatedData['prenom'],
            'email' => $validatedData['email'],
            'telephone' => $validatedData['telephone'],
            'domaine_formation' => $validatedData['domaines'],
            'password' => Hash::make($validatedData['password']),
            'isActive' => false,
        ]);

        return response()->json([
            'message' => 'Formateur enregistré avec succès.',
            'formateur_id' => $formateur->id,
        ], 201);
    }

    /**
     * Télécharger les fichiers du formateur.
     */
    public function uploadFiles(Request $request, $id)
    {
         
        \Log::info('Fichiers reçus :', $request->all());
        // Valider les fichiers
        try {
            $validated = $request->validate([
                'cv' => 'nullable|file|mimes:pdf|max:10240',
                'photo' => 'nullable|file|mimes:jpg,jpeg,png|max:10240',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Validation échouée.',
                'errors' => $e->errors(),
            ], 422);
        }
    
        // Vérifier si le formateur existe
        $formateur = User::findOrFail($id);
    
        // Initialiser les chemins des fichiers
        $cvPath = null;
        $photoPath = null;
    
        // Stocker le CV
        if ($request->hasFile('cv')) {
            $cv = $request->file('cv');
            $cvPath = 'cvs/' . uniqid() . '_' . $cv->getClientOriginalName();
            Storage::disk('public')->put($cvPath, file_get_contents($cv));
        }
    
        // Stocker la photo
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $photoPath = 'photos/' . uniqid() . '_' . $photo->getClientOriginalName();
            Storage::disk('public')->put($photoPath, file_get_contents($photo));
        }
    
        // Mettre à jour les chemins des fichiers dans la base de données
        $formateur->update([

            
            'cv' => $cvPath,
            'photo' => $photoPath,
        ]);
    
        return response()->json([
            'message' => 'Fichiers téléchargés et enregistrés avec succès.',
            'formateur' => $formateur,
        ], 200);
    }

    public function showFile($id, $type)
{
    $formateur = User::findOrFail($id);

    // Vérifier le type de fichier (cv ou photo)
    if ($type === 'cv' && $formateur->cv) {
        $filePath = $formateur->cv;
    } elseif ($type === 'photo' && $formateur->photo) {
        $filePath = $formateur->photo;
    } else {
        abort(404, 'Fichier non trouvé.');
    }

    // Générer une URL signée pour sécuriser l'accès au fichier
    return response()->json([
        'file_url' => asset('storage/' . $filePath),
    ]);
}

    /**
     * Afficher la liste des formateurs.
     */
    public function listFormateurs()
    {
        $formateurs = User::whereNotNull('domaine_formation')->get();

        return view('pages.formateurs.index', compact('formateurs'));
    }
}