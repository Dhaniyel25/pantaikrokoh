@extends('backend/layout/main')

@section('content')
    <div class="container">
        <h1>Tambah Kontak</h1>
        <form action="{{ route('kontak.prosesTambah') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="no_hp">NO HP</label>
                <input type="text" name="no_hp" id="no_hp" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="surel">Surel</label>
                <input type="email" name="surel" id="surel" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kontak.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection
