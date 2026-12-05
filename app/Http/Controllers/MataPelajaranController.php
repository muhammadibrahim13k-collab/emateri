<?php

namespace App\Http\Controllers;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller {
    public function index(Request $request) {
        $query = MataPelajaran::query();
        if ($request->search) {
            $query->where('nama_mapel', 'like', "%{$request->search}%")
                  ->orWhere('kode_mapel', 'like', "%{$request->search}%");
        }
        $mapels = $query->latest()->paginate(8);
        return view('mapel.index', compact('mapels'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'kode_mapel' => 'required|unique:mata_pelajarans,kode_mapel',
            'nama_mapel' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
        ]);
        MataPelajaran::create($data);
        return back()->with('success', 'Mata pelajaran berhasil ditambahkan!');
    }

    public function update(Request $request, MataPelajaran $mapel) {
        $data = $request->validate([
            'kode_mapel' => 'required|unique:mata_pelajarans,kode_mapel,' . $mapel->id,
            'nama_mapel' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
        ]);
        $mapel->update($data);
        return back()->with('success', 'Mata pelajaran berhasil diperbarui!');
    }

    public function destroy(MataPelajaran $mapel) {
        $mapel->delete();
        return back()->with('success', 'Mata pelajaran berhasil dihapus!');
    }
}