@extends('backend.layout.main')

@section('content')
    <div class="container-fluid">
        <h1>Tambah Deskripsi</h1>
        <form action="{{ route('deskripsi.prosesTambah') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi-editor" class="form-control" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('deskripsi.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    <script>
        ClassicEditor
            .create(document.querySelector('#deskripsi-editor'))
            .then(editor => {
                console.log(editor);
            })
            .catch(error => {
                console.error(error);
            });
    </script>
@endsection
