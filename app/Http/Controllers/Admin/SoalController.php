<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\Soal;
use Illuminate\Http\Request;

class SoalController extends Controller
{
    private function getAllowedSubbab(?Materi $materi): array
    {
        return match ((int) optional($materi)->urutan_bab) {
            1, 2    => ['A', 'B', 'C'],
            3       => ['A', 'B'],
            4       => ['A', 'B', 'C', 'D'],
            default => ['A', 'B', 'C', 'D'],
        };
    }

    public function index()
    {
        $soals = Soal::with('materi')->latest()->get();
        return view('admin.soal.soal', compact('soals'));
    }

    public function create()
    {
        $materis = Materi::orderBy('urutan_bab', 'asc')->get();
        return view('admin.soal.tambahsoal', compact('materis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'materi_id'     => 'required|exists:materis,id',
            'subbab'        => 'required|in:A,B,C,D',
            'tipe_soal'     => 'required|in:utama,remedial',
            'pertanyaan'    => 'required|string',
            'opsi_a'        => 'required|string|max:255',
            'opsi_b'        => 'required|string|max:255',
            'opsi_c'        => 'required|string|max:255',
            'opsi_d'        => 'required|string|max:255',
            'kunci_jawaban' => 'required|in:A,B,C,D',
        ]);

        $materi = Materi::find($request->materi_id);
        $allowedSubbab = $this->getAllowedSubbab($materi);

        if (!in_array($request->subbab, $allowedSubbab, true)) {
            return back()
                ->withErrors(['subbab' => 'Subbab ' . $request->subbab . ' tidak tersedia untuk Bab ' . $materi->urutan_bab . '.'])
                ->withInput();
        }

        Soal::create($request->all());

        return redirect()->route('admin.soal.index')->with('status', 'Soal berhasil ditambahkan!');
    }

    public function edit(Soal $soal)
    {
        $materis = Materi::orderBy('urutan_bab', 'asc')->get();
        return view('admin.soal.editsoal', compact('soal', 'materis'));
    }

    public function update(Request $request, Soal $soal)
    {
        $request->validate([
            'materi_id'     => 'required|exists:materis,id',
            'subbab'        => 'required|in:A,B,C,D',
            'tipe_soal'     => 'required|in:utama,remedial',
            'pertanyaan'    => 'required|string',
            'opsi_a'        => 'required|string|max:255',
            'opsi_b'        => 'required|string|max:255',
            'opsi_c'        => 'required|string|max:255',
            'opsi_d'        => 'required|string|max:255',
            'kunci_jawaban' => 'required|in:A,B,C,D',
        ]);

        $materi = Materi::find($request->materi_id);
        $allowedSubbab = $this->getAllowedSubbab($materi);

        if (!in_array($request->subbab, $allowedSubbab, true)) {
            return back()
                ->withErrors(['subbab' => 'Subbab ' . $request->subbab . ' tidak tersedia untuk Bab ' . $materi->urutan_bab . '.'])
                ->withInput();
        }

        $soal->update($request->all());

        return redirect()->route('admin.soal.index')->with('status', 'Soal berhasil diperbarui!');
    }

    public function destroy(Soal $soal)
    {
        $soal->delete();
        return redirect()->route('admin.soal.index')->with('status', 'Soal berhasil dihapus!');
    }
}