<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Models\User; 
class UserController extends Controller
{
    //ajout user

    
    public function inscriptionUtilisateur(Request $request)
    {
        try {

            $validated = $request->validate([
                'nom' => 'required|string|max:255',
                'username' => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'password' => 'required|string|min:6',
                'admin' => 'boolean'
            ]);
        } catch(Exception $e) {
            return $e->getMessage();
        } 
         

        $utilisateur = User::create([
            'name' => $validated['nom'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']), 
            'admin' => $validated['admin'] ?? false,
        ]);

        return response()->json([
            'utilisateur' => $utilisateur,
        ], 201);
    }

    // Supprimer 

    
    public function supprimerCompteUtilisateur($id)
    {
        $utilisateur = User::find($id);

        if (!$utilisateur) {
            return response()->json(['message' => 'Utilisateur introuvable'], 404);
        }

        $utilisateur->delete();

        return response()->json(['message' => 'Compte utilisateur supprimé avec succès'], 200);
    }

    // read useurs 
    public function listeUtilisateurs()
{
    $utilisateurs = User::select('*')->get();

    return response()->json([
        'utilisateurs' => $utilisateurs,
    ], 200);
}

    // Modifier nom & prénom
    public function modifierNomPrenomUtilisateur(Request $request, $id)
    {
        $utilisateur = User::find($id);

        if (!$utilisateur) {
            return response()->json(['message' => 'Utilisateur introuvable'], 404);
        }

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
        ]);

        $utilisateur->update([
            'name' => $validated['nom'],
            'username' => $validated['prenom'],
        ]);

        return response()->json([
            'utilisateur' => $utilisateur,
        ], 200);
    }

    public function mettreAJourPhotoProfile(Request $request, $id)
    {

        try {
            $validated = $request->validate([
                'profile_picture' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            $utilisateur = User::find($id);

            if (!$utilisateur) {
                return response()->json(['message' => 'Utilisateur introuvable'], 404);
            }

            if ($request->hasFile('profile_picture')) {
                $file = $request->file('profile_picture');

                $fileName = time() . '.' . $file->extension();

                $path = $file->storeAs('public/profile_pictures', $fileName);

                $utilisateur->profile_picture = $path;
                $utilisateur->save();
                if ($request->hasFile('profile_picture')) {
                    dd('Le fichier est présent.');
                } else {

                    dd('Le fichier n\'est pas présent.');
                }
            }

            return response()->json([
                'utilisateur' => $utilisateur,
            ], 200);

        } catch (Exception $e) {
            return response()->json(['message' => 'Erreur: ' . $e->getMessage()], 500);
        }
    }

}