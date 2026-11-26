@extends('layouts.app')

@section('title', 'Form Aset')

@section('content')
    <h2 class="judul-form">{{ $aset->exists ? 'Edit Aset' : 'Tambah Aset' }}</h2>

    <form class="form-data" method="POST"
        action="{{ $aset->exists ? route('aset.update', $aset->id) : route('aset.store') }}">
        @csrf
        @if ($aset->exists)
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="nama_aset">Nama Aset:</label>
            <input type="text" id="nama_aset" name="nama_aset"
                value="{{ old('nama_aset', $aset->nama_aset) }}" required>
        </div>

        <div class="form-group">
            <label for="jenis">Jenis:</label>
            <select id="jenis" name="jenis" required>
                @foreach ($daftarJenis as $j)
                    <option value="{{ $j }}" {{ old('jenis', $aset->jenis) == $j ? 'selected' : '' }}>
                        {{ $j }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="merek">Merek:</label>
            <input type="text" id="merek" name="merek"
                value="{{ old('merek', $aset->merek) }}" required>
        </div>

        <div class="form-group">
            <label for="nama_departemen">Departemen:</label>
            <select id="nama_departemen" name="nama_departemen" required>
                @foreach ($daftarDep as $d)
                    <option value="{{ $d->nama_departemen }}"
                        {{ old('nama_departemen', optional($aset->departemen)->nama_departemen) == $d->nama_departemen ? 'selected' : '' }}>
                        {{ $d->nama_departemen }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="status">Status:</label>
            <select id="status" name="status" required>
                @foreach ($daftarStatus as $s)
                    <option value="{{ $s }}" {{ old('status', $aset->status) == $s ? 'selected' : '' }}>
                        {{ $s }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit">Simpan</button>
    </form>
@endsection
