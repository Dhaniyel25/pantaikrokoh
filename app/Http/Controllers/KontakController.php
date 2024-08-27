<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    // Menampilkan daftar kontak
    public function index()
    {
        $kontaks = Kontak::all();
        return view('backend.content.kontak.index', compact('kontaks'));
    }

    // Form tambah kontak
    public function tambah()
    {
        return view('backend.content.kontak.tambah');
    }

    // Proses tambah kontak
    public function prosesTambah(Request $request)
    {
        $request->validate([
            'no_hp' => 'required',
            'surel' => 'required|email',
        ]);

        Kontak::create($request->all());
        return redirect()->route('kontak.index')
            ->with('success', 'Kontak berhasil ditambahkan');
    }

    // Form edit kontak
    public function edit($id)
    {
        $kontak = Kontak::findOrFail($id);
        return view('backend.content.kontak.edit', compact('kontak'));
    }

    // Proses edit kontak
    public function prosesEdit(Request $request, $id)
    {
        $request->validate([
            'no_hp' => 'required',
            'surel' => 'required|email',
        ]);

        $kontak = Kontak::findOrFail($id);
        $kontak->update($request->all());
        return redirect()->route('kontak.index')
            ->with('success', 'Kontak berhasil diubah');
    }

    // Hapus kontak
    public function delete($id)
    {
        $kontak = Kontak::findOrFail($id);
        $kontak->delete();
        return redirect()->route('kontak.index')
            ->with('success', 'Kontak berhasil dihapus');
    }
}
