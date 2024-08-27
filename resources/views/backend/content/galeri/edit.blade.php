@extends('backend/layout/main')
@section('content')
    <div class="container mt-5">
        <form action="{{ route('galeri.prosesEdit', $galeri->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="gambar">Gambar</label>
                <input type="file" class="form-control" name="gambar">
                <img src="{{ asset('images/' . $galeri->gambar) }}" alt="Gambar" width="100">
            </div>
            <!-- Hapus bagian deskripsi -->
            <!--
            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea class="form-control" name="deskripsi" rows="3" required>{{ $galeri->deskripsi }}</textarea>
            </div>
            -->
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('galeri.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
