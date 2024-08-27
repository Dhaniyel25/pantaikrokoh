<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function index()
    {
        $galeri = Galeri::all();
        return view('backend.content.galeri.index', compact('galeri'));
    }

    public function tambah()
    {
        return view('backend.content.galeri.tambah');
    }

    public function prosesTambah(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $file = $request->file('gambar');
        $nama_gambar = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('images'), $nama_gambar);

        Galeri::create([
            'gambar' => $nama_gambar,
        ]);

        return redirect()->route('galeri.index');
    }

    public function edit(Galeri $galeri)
    {
        return view('backend.content.galeri.edit', compact('galeri'));
    }

    public function prosesEdit(Request $request, Galeri $galeri)
    {
        $request->validate([
            'gambar' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            // Delete old image
            if (file_exists(public_path('images/' . $galeri->gambar))) {
                unlink(public_path('images/' . $galeri->gambar));
            }

            $file = $request->file('gambar');
            $nama_gambar = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $nama_gambar);
            $galeri->gambar = $nama_gambar;
        }

        $galeri->save();

        return redirect()->route('galeri.index');
    }

    public function delete(Galeri $galeri)
    {
        if (file_exists(public_path('images/' . $galeri->gambar))) {
            unlink(public_path('images/' . $galeri->gambar));
        }
        $galeri->delete();

        return redirect()->route('galeri.index');
    }
}

