<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Http\Requests\StoreEtudiantRequest;
use App\Http\Requests\UpdateEtudiantRequest;


class EtudiantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $etudiants = Etudiant::with(['faculte','province'])->get();

        return response()->json($etudiants);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEtudiantRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('photo_profil')) {
            $data['photo_profil'] = $request->file('photo_profil')->store('etudiants', 'public');
        }

        $etudiant = Etudiant::create($data);

        return response()->json([
            'message' => 'Etudiant créé avec succès',
            'data' => $etudiant
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Etudiant $etudiant)
    {
        $etudiant->load(['faculte','province']);

        return response()->json($etudiant);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEtudiantRequest $request, Etudiant $etudiant)
    {
        $data = $request->validated();

        // mise à jour photo
        if($request->hasFile('photo_profil')){
            $data['photo_profil'] = $request->file('photo_profil')->store('etudiants','public');
        }

        $etudiant->update($data);

        return response()->json([
            'message' => 'Etudiant modifié avec succès',
            'data' => $etudiant
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Etudiant $etudiant)
    {
        $etudiant->delete();

        return response()->json([
            'message' => 'Etudiant supprimé avec succès'
        ]);
    }
}