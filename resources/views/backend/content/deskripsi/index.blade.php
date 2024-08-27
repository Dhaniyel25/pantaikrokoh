@extends('backend/layout/main')
@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Deskripsi</h1>
        <a href="{{ route('deskripsi.tambah') }}" class="btn btn-primary">Tambah Deskripsi</a>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Membungkus tabel dengan div table-responsive -->
        <div class="table-responsive">
            <table class="table">
                <thead>
                <tr>
                    <th>No</th>
                    <th>Deskripsi</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($deskripsis as $deskripsi)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $deskripsi->deskripsi }}</td>
                        <td>
                            <div class="btn-group-vertical">
                                <a href="{{ route('deskripsi.edit', $deskripsi->id) }}" class="btn btn-warning btn-sm btn-block mb-1">Edit</a>
                                <form action="{{ route('deskripsi.delete', $deskripsi->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm btn-block">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
