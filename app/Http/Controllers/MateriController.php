<?php

namespace App\Http\Controllers;
use App\Models\Materi;
use App\Models\MataPelajaran;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class MateriController extends Controller {
    public function dashboard() {
        $totalMapel = MataPelajaran::count();
        $totalMateri = Materi::count();
        $totalKategori = Kategori::count();
        
        // Data untuk Grafik Inovasi (Chart.js)
        $chartData = MataPelajaran::withCount('materis')->get();
        $materiTerbaru = Materi::with(['mataPelajaran', 'kategori'])->latest()->take(5)->get();

        return view('dashboard', compact('totalMapel', 'totalMateri', 'totalKategori', 'chartData', 'materiTerbaru'));
    }

    public function index(Request $request) {
        $query = Materi::with(['mataPelajaran', 'kategori', 'user']);

        // Fitur Pencarian & Filter
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('mapel_id')) {
            $query->where('mata_pelajaran_id', $request->mapel_id);
        }
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $materis = $query->latest()->paginate(6)->withQueryString();
        $mapels = MataPelajaran::all();
        $kategoris = Kategori::all();

        return view('materi.index', compact('materis', 'mapels', 'kategoris'));
    }

    public function store(Request $request) {
        $request->validate([
            'judul' => 'required|string|max:255',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi' => 'nullable|string',
            'file_materi' => 'required|mimes:pdf,doc,docx,ppt,pptx|max:5120', // Max 5MB
        ]);

        $path = $request->file('file_materi')->store('materi_files', 'public');

        Materi::create([
            'judul' => $request->judul,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'kategori_id' => $request->kategori_id,
            'user_id' => auth()->id(),
            'deskripsi' => $request->deskripsi,
            'file_path' => $path,
        ]);

        return back()->with('success', 'Materi berhasil diunggah!');
    }

    public function update(Request $request, Materi $materi) {
        $request->validate([
            'judul' => 'required|string|max:255',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi' => 'nullable|string',
            'file_materi' => 'nullable|mimes:pdf,doc,docx,ppt,pptx|max:5120',
        ]);

        $data = $request->only(['judul', 'mata_pelajaran_id', 'kategori_id', 'deskripsi']);

        if ($request->hasFile('file_materi')) {
            Storage::disk('public')->delete($materi->file_path);
            $data['file_path'] = $request->file('file_materi')->store('materi_files', 'public');
        }

        $materi->update($data);
        return back()->with('success', 'Materi berhasil diperbarui!');
    }

    public function destroy(Materi $materi) {
        Storage::disk('public')->delete($materi->file_path);
        $materi->delete();
        return back()->with('success', 'Materi dan file berhasil dihapus!');
    }

    public function cetakPdf() {
        $materis = Materi::with(['mataPelajaran', 'kategori', 'user'])->latest()->get();
        $pdf = Pdf::loadView('materi.pdf', compact('materis'))->setPaper('a4', 'landscape');
        return $pdf->download('Laporan-Materi-Pembelajaran.pdf');
    }
}