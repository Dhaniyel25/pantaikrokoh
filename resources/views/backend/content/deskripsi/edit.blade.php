@extends('backend/layout/main')
@section('content')
    <div class="container">
        <h1>Edit Deskripsi</h1>
        <form action="{{ route('deskripsi.prosesEdit', $deskripsi->id) }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <!-- Menambahkan atribut rows dan style untuk mengubah ukuran textarea -->
                <textarea name="deskripsi" id="deskripsi" class="form-control" rows="10" style="resize: vertical; min-height: 150px;" required>{{ $deskripsi->deskripsi }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('deskripsi.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection
