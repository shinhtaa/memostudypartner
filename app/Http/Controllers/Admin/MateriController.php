<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use Illuminate\Http\Request;

class MateriController extends Controller
{
    public function index()
    {
        $materis = Materi::orderBy('urutan_bab', 'asc')->get();
        return view('admin.materi.materi', compact('materis'));
    }

    public function create()
    {
        return view('admin.materi.tambahmateri');
    }

    public function store(Request $request)
    {
        $request->validate([
            'urutan_bab' => 'required|integer|min:1',
            'judul_bab'  => 'required|string|max:255',
            'ringkasan'  => 'required|string',
            'isi_materi' => 'required|string',
        ]);

        Materi::create($request->all());

        return redirect()->route('admin.materi.index')->with('status', 'Bab materi berhasil ditambahkan!');
    }

    public function edit(Materi $materi)
    {
        return view('admin.materi.editmateri', compact('materi'));
    }

    public function update(Request $request, Materi $materi)
    {
        $request->validate([
            'urutan_bab' => 'required|integer|min:1',
            'judul_bab'  => 'required|string|max:255',
            'ringkasan'  => 'required|string',
            'isi_materi' => 'required|string',
        ]);

        $materi->update($request->all());

        return redirect()->route('admin.materi.index')->with('status', 'Bab materi berhasil diperbarui!');
    }

    public function destroy(Materi $materi)
    {
        $materi->delete();
        return redirect()->route('admin.materi.index')->with('status', 'Bab materi berhasil dihapus!');
    }
}