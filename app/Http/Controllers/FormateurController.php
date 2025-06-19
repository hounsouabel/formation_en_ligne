<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Notifications\NewFormateurNotification;
use App\Notifications\CodeVerificationFormateur;
use App\Notifications\RefusFormateur;

class FormateurController extends Controller
{
    /**
     * Affiche la liste de toutes les demandes de formateur.
     */
    public function index()
    {
        $formateurs = User::whereNotNull('formateur_status')
            ->select('id', 'nom', 'prenom', 'email', 'telephone', 'cv', 'domaine_formation', 'photo', 'formateur_status')
            ->get();

        return view('pages.formateurs.index', compact('formateurs'));
    }

    /**
     * Enregistre une nouvelle demande de formateur.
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

        // Stockage des fichiers
        $cvPath = $request->file('cv')->store('cvs', 'public');
        $photoPath = $request->hasFile('photo') ? $request->file('photo')->store('photos', 'public') : null;

        // Création de l'utilisateur en attente de validation
        $user = User::create([
            'nom' => $validatedData['nom'],
            'prenom' => $validatedData['prenom'],
            'email' => $validatedData['email'],
            'telephone' => $validatedData['telephone'],
            'domaine_formation' => $validatedData['domaines'],
            'password' => Hash::make($validatedData['password']),
            'cv' => $cvPath,
            'photo' => $photoPath,
            'isActive' => false,
            'formateur_status' => 'pending',
        ]);

        // Notification à l'admin
        try {
            Notification::route('mail', 'hounsouabel24@gmail.com')
                ->notify(new NewFormateurNotification($user));
        } catch (\Exception $e) {
            Log::error('Erreur notification admin: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Votre demande a bien été envoyée. Elle est en cours de révision par l\'administrateur.',
            'user_id' => $user->id,
            'redirect_url' => url('/demande-en-revision'),
        ], 201);
    }

    /**
     * Accepte une demande de formateur et envoie le code de vérification via Notification.
     */
    public function accepterDemande($id)
    {
        $user = User::findOrFail($id);

        // Générer un code de vérification unique
        $code = strtoupper(Str::random(6));
        $user->verification_code = $code;
        $user->formateur_status = 'approved';
        $user->save();

        // Envoi du code de vérification via Notification au formateur concerné
        try {
            Notification::route('mail', $user->email)
                ->notify(new CodeVerificationFormateur($user, $code));
        } catch (\Exception $e) {
            Log::error('Erreur envoi notification code formateur: ' . $e->getMessage());
            return response()->json(['message' => 'Erreur lors de l\'envoi du mail.'], 500);
        }

        return response()->json(['message' => 'Code envoyé au formateur avec succès.']);
    }

    /**
     * Refuse une demande de formateur et envoie une notification de refus.
     */
    public function refuserDemande(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->formateur_status = 'rejected';
        $user->save();

        // Envoi de la notification de refus au formateur concerné
        try {
            Notification::route('mail', $user->email)
                ->notify(new RefusFormateur($user, $request->motif ?? null));
        } catch (\Exception $e) {
            Log::error('Erreur envoi notification refus formateur: ' . $e->getMessage());
            return response()->json(['message' => 'Erreur lors de l\'envoi du mail.'], 500);
        }

        return response()->json(['message' => 'Message de refus envoyé au formateur.']);
    }
}