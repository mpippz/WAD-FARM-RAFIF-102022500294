@extends('layouts.app')

@section('title', 'Data Aset')

@section('content')
    <h2>Data Aset PC / Laptop</h2>

    <p class="toolbar">
        <a href="{{ route('aset.create') }}">+ Tambah Aset</a>
    </p>

    <table class="tabel">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Aset</th>
                <th>Jenis</th>
                <th>Merek</th>
                <th>Departemen</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($aset as $a)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $a->nama_aset }}</td>
                    <td>{{ $a->jenis }}</td>
                    <td>{{ $a->merek }}</td>
                    <td>{{ $a->departemen->nama_departemen ?? '-' }}</td>
                    <td>{{ $a->status }}</td>
                    <td class="aksi">
                        <a href="{{ route('aset.edit', $a) }}">Edit</a> |
                        <form action="{{ route('aset.destroy', $a) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus aset ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-link">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada data aset.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
