@extends('layouts.app')

@section('title', 'Form Departemen')

@section('content')
    <h2 class="judul-form">{{ $departemen->exists ? 'Edit Departemen' : 'Tambah Departemen' }}</h2>

    <form class="form-data" method="POST"
          action="{{ $departemen->exists ? route('departemen.update', $departemen) : route('departemen.store') }}">
        @csrf
        @if ($departemen->exists)
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="nama_departemen">Nama Departemen:</label>
            <input type="text" id="nama_departemen" name="nama_departemen"
                   value="{{ old('nama_departemen', $departemen->nama_departemen) }}" required>
            @error('nama_departemen') <div class="pesan-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="lokasi">Lokasi:</label>
            <input type="text" id="lokasi" name="lokasi"
                   value="{{ old('lokasi', $departemen->lokasi) }}" required>
            @error('lokasi') <div class="pesan-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="penanggung_jawab">Penanggung Jawab:</label>
            <input type="text" id="penanggung_jawab" name="penanggung_jawab"
                   value="{{ old('penanggung_jawab', $departemen->penanggung_jawab) }}" required>
            @error('penanggung_jawab') <div class="pesan-error">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Simpan</button>
        <a href="{{ route('departemen.index') }}">Batal</a>
    </form>
@endsection
