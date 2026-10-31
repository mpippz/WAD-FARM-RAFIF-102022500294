@extends('layouts.app')

@section('title', 'Data Departemen')

@section('content')
    <h2>Data Departemen</h2>

    <p class="toolbar">
        <a href="{{ route('departemen.create') }}">+ Tambah Departemen</a>
    </p>

    <table class="tabel">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Departemen</th>
                <th>Lokasi</th>
                <th>Penanggung Jawab</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($departemen as $d)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $d->nama_departemen }}</td>
                    <td>{{ $d->lokasi }}</td>
                    <td>{{ $d->penanggung_jawab }}</td>
                    <td class="aksi">
                        <a href="{{ route('departemen.edit', $d) }}">Edit</a> |
                        <form action="{{ route('departemen.destroy', $d) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus departemen ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-link">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada data departemen.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
