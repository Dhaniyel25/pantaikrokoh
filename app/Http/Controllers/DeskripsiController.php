<?php

namespace App\Http\Controllers;

use App\Models\Deskripsi;
use Illuminate\Http\Request;

class DeskripsiController extends Controller
{
    // Menampilkan daftar deskripsi
    public function index()
    {
        $deskripsis = Deskripsi::all();
        return view('backend.content.deskripsi.index', compact('deskripsis'));
    }

    // Form tambah deskripsi
    public function tambah()
    {
        return view('backend.content.deskripsi.tambah');
    }

    // Proses tambah deskripsi
    public function prosesTambah(Request $request)
    {
        $request->validate([
            'deskripsi' => 'required',
        ]);

        Deskripsi::create([
            'deskripsi' => $request->input('deskripsi')
        ]);

        return redirect()->route('deskripsi.index')
            ->with('success', 'Deskripsi berhasil ditambahkan');
    }

    // Form edit deskripsi
    public function edit($id)
    {
        $deskripsi = Deskripsi::findOrFail($id);
        return view('backend.content.deskripsi.edit', compact('deskripsi'));
    }

    // Proses edit deskripsi
    public function prosesEdit(Request $request, $id)
    {
        $request->validate([
            'deskripsi' => 'required',
        ]);

        $deskripsi = Deskripsi::findOrFail($id);
        $deskripsi->update([
            'deskripsi' => $request->input('deskripsi')
        ]);

        return redirect()->route('deskripsi.index')
            ->with('success', 'Deskripsi berhasil diubah');
    }

    // Hapus deskripsi
    public function delete($id)
    {
        $deskripsi = Deskripsi::findOrFail($id);
        $deskripsi->delete();
        return redirect()->route('deskripsi.index')
            ->with('success', 'Deskripsi berhasil dihapus');
    }
}
