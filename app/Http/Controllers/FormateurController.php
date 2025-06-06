<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;
use App\Notifications\NewFormateurNotification;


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
        'cv' => 'required|file|mimes:pdf|max:10240',
        'photo' => 'nullable|file|mimes:jpg,jpeg,png|max:10240',
    ]);

    $cvPath = $request->file('cv')->store('cvs', 'public');
    $photoPath = null;
    if ($request->hasFile('photo')) {
        $photoPath = $request->file('photo')->store('photos', 'public');
    }

    $formateur = User::create([
        'nom' => $validatedData['nom'],
        'prenom' => $validatedData['prenom'],
        'email' => $validatedData['email'],
        'telephone' => $validatedData['telephone'],
        'domaine_formation' => $validatedData['domaines'],
        'password' => \Hash::make($validatedData['password']),
        'cv' => $cvPath,
        'photo' => $photoPath,
        'isActive' => false,
    ]);

    $formateur->assignRole('Formateur');

    // Notifier l'administrateur par mail
    try {
        \Notification::route('mail', 'hounsouabel24@gmail.com')
            ->notify(new NewFormateurNotification($formateur));
    } catch (\Exception $e) {
        // Log l'erreur mais ne bloque pas l'inscription
        \Log::error('Erreur notification admin: ' . $e->getMessage());
    }

    return response()->json([
        'message' => 'Formateur enregistré avec succès.',
        'formateur_id' => $formateur->id,
        'redirect_url' => url('/dashboard-trainer'), // <-- modifié ici
    ], 201);
}

    /**
     * Afficher la liste des formateurs.
     */
    public function listFormateurs()
    {
        $formateurs = User::whereNotNull('domaine_formation')->get();

        $title = 'Supprimer ce formateur!';
        $text = "Êtes-vous sûr de vouloir supprimer ce formateur? Cette action est irréversible.";
        Alert::warning($title, $text)
            ->showConfirmButton('Oui, Supprimer!', '#3085d6');

        return view('pages.formateurs.index', compact('formateurs'));
    }

    /**
     * Supprimer un formateur.
     */
    public function deleteFormateur($id)
    {
        $formateur = User::findOrFail($id);

        // Supprimer le CV et la photo du formateur
        if ($formateur->cv) {
            Storage::disk('public')->delete($formateur->cv);
        }
        if ($formateur->photo) {
            Storage::disk('public')->delete($formateur->photo);
        }

        $formateur->delete();

        return to_route('formateurs.index')->with('success', 'Formateur supprimé avec succès');
    }
}