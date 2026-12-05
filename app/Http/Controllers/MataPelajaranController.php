<?php

namespace App\Http\Controllers;

use App\Http\Requests\MataPelajaran\StoreMataPelajaranRequest;
use App\Http\Requests\MataPelajaran\UpdateMataPelajaranRequest;
use App\Models\Mata_pelajaran as Mapel;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Mapel::latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMataPelajaranRequest $request)
    {
        $mapel = $request->user()->mata_pelajaran()->create($request->validated());
        return response()->json($mapel, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        return response()->json($this->findOwnedMapel($request, $id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMataPelajaranRequest $request, $id)
    {
        $mapel = $this->findOwnedMapel($request, $id);
        $mapel->update($request->validated());
        return response()->json($mapel);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $this->findOwnedMapel($request, $id)->delete();
        return response()->json(['message' => 'Mata pelajaran berhasil dihapus!']);
    }

    private function findMapel($id)
    {
        $mapel = Mapel::find($id);
        if (!$mapel) {
            abort(404, 'Mata pelajaran tidak ditemukan!');
        }
        return $mapel;
    }

    private function findOwnedMapel(Request $request, $id)
    {
        $mapel = $this->findMapel($id);
        if ($mapel->user_id != $request->user()->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengubah mata pelajaran ini');
        }
        return $mapel;
    }
}
