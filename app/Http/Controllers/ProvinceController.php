<?php
namespace App\Http\Controllers;

use App\Models\Province;
use App\Http\Requests\StoreProvinceRequest;
use App\Http\Requests\UpdateProvinceRequest;

class ProvinceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $provinces = Province::all();

        return response()->json($provinces);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProvinceRequest $request)
    {
        $province = Province::create([
            'nom' => $request->nom
        ]);

        return response()->json([
            'message' => 'Province créée avec succès',
            'data' => $province
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Province $province)
    {
        return response()->json($province);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProvinceRequest $request, Province $province)
    {
        $province->update([
            'nom' => $request->nom
        ]);

        return response()->json([
            'message' => 'Province mise à jour avec succès',
            'data' => $province
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Province $province)
    {
        $province->delete();

        return response()->json([
            'message' => 'Province supprimée avec succès'
        ]);
    }
}