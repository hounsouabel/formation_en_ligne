<?php

namespace App\Http\Controllers;

use App\Models\Apprenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class ApprenantController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:apprenants,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'message' => 'Erreur de validation.'
            ], 422);
        }

        $apprenant = Apprenant::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->phone,
            'password' => Hash::make($request->motdepasse),
        ]);

        // Assigner le rôle "Apprenant" (Spatie)
        if (Role::where('name', 'Apprenant')->exists()) {
            $apprenant->assignRole('Apprenant');
        }

        // Redirection vers la page de formations
        return redirect('/formation');
    }

    public function index()
{
    $apprenants = \App\Models\Apprenant::select('nom', 'prenom', 'email', 'telephone')->get();
    return view('pages.apprenants.index', compact('apprenants'));
}
}