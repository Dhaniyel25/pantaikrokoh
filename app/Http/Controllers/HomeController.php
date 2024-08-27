<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deskripsi;
use App\Models\Galeri;
use App\Models\Kontak;

class HomeController extends Controller
{
    public function index()
    {
        $deskripsis = Deskripsi::all();
        $galeri = Galeri::all();
        $kontaks = Kontak::all(['no_hp', 'surel']); // Ambil hanya kolom no_hp dan surel

        // Provide default messages if no data is found
        if ($deskripsis->isEmpty()) {
            $deskripsis = collect([(object) ['deskripsi' => 'Deskripsi belum tersedia.']]);
        }

        if ($galeri->isEmpty()) {
            $galeri = collect([(object) ['gambar' => 'default.jpg']]); // Default image placeholder
        }

        if ($kontaks->isEmpty()) {
            $kontaks = collect([(object) ['no_hp' => 'Nomor HP belum tersedia.', 'surel' => 'Email belum tersedia.']]);
        }

        return view('frontend.layout.main', compact('deskripsis', 'galeri', 'kontaks'));
    }
}

