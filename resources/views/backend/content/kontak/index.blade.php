@extends('backend/layout/main')
@section('content')
    <div class="container">
        <h1>Kontak</h1>
        <a href="{{ route('kontak.tambah') }}" class="btn btn-primary">Tambah Kontak</a>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>No</th>
                    <th>Konten</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($kontaks as $kontak)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            NO HP: {{ $kontak->no_hp }}<br>
                            Surel: {{ $kontak->surel }}
                        </td>
                        <td>
                            <a href="{{ route('kontak.edit', $kontak->id) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('kontak.delete', $kontak->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
