<?php

namespace App\Http\Controllers;

use App\Http\Requests\Modul\StoreModulRequest;
use App\Http\Requests\Modul\UpdateModulRequest;
use App\Models\Modul;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ModulController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Modul::with('mata_pelajaran')->latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreModulRequest $request)
    {
        $data = $request->safe()->only(['judul', 'deskripsi', 'kelas', 'mapel_id']);

        if ($request->hasFile('file')) {
            $data = [...$data, ...$this->storeFile($request->file('file'))];
        }

        $modul = Modul::create($data);
        return response()->json($modul, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return response()->json($this->findModul($id)->load('mata_pelajaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateModulRequest $request, $id)
    {
        $modul = $this->findModul($id);
        $data = $request->safe()->only(['judul', 'deskripsi', 'kelas', 'mapel_id']);

        if ($request->hasFile('file')) {
            $this->deleteFile($modul);
            $data = [...$data, ...$this->storeFile($request->file('file'))];
        } elseif ($request->boolean('remove_file')) {
            $this->deleteFile($modul);
            $data = [...$data, 'file' => null, 'file_name' => null];
        }

        $modul->update($data);
        return response()->json($modul);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $modul = $this->findModul($id);
        $this->deleteFile($modul);
        $modul->delete();
        return response()->json(['message' => 'Modul berhasil dihapus']);
    }

    private function findModul($id)
    {
        $modul = Modul::find($id);
        if (!$modul) {
            abort(404, 'Modul tidak ditemukan');
        }
        return $modul;
    }

    public function file($id)
    {
        $modul = $this->findModul($id);

        if (!$modul->file || !Storage::disk('local')->exists($modul->file)) {
            abort(404, 'File tidak ditemukan');
        }

        return Storage::disk('local')->response($modul->file, $modul->file_name, [], 'inline');
    }

    public function storeFile(UploadedFile $file)
    {
        return [
            'file' => $file->store('modul', 'local'),
            'file_name' => $file->getClientOriginalName(),
        ];
    }

    private function deleteFile(Modul $modul): void
    {
        if ($modul->file) {
            Storage::disk('local')->delete($modul->file);
        }
    }
}
