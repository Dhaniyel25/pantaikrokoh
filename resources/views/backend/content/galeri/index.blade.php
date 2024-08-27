@extends('backend/layout/main')
@section('content')
    <div class="container">
        <h1>Galeri</h1>
        <a href="{{ route('galeri.tambah') }}" class="btn btn-primary mb-3">
            <i class="bi bi-plus"></i> Tambah Galeri
        </a>
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <!-- Hapus kolom Deskripsi -->
                <!-- <th>Deskripsi</th> -->
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($galeri as $g)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><img src="{{ asset('images/' . $g->gambar) }}" alt="Gambar" width="100"></td>
                    <!-- Hapus bagian yang menampilkan deskripsi -->
                    <!-- <td>{{ $g->deskripsi }}</td> -->
                    <td>
                        <a href="{{ route('galeri.edit', $g->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('galeri.delete', $g->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
