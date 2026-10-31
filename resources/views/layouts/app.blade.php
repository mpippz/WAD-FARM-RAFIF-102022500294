<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Manajemen Aset PC')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>Sistem Manajemen Aset PC</h1>
        <nav>
            <a href="{{ route('aset.index') }}"
               class="{{ request()->routeIs('aset.index') ? 'aktif' : '' }}">Data Aset</a>
            <a href="{{ route('aset.create') }}"
               class="{{ request()->routeIs('aset.create', 'aset.edit') ? 'aktif' : '' }}">Tambah Aset</a>
            <a href="{{ route('departemen.index') }}"
               class="{{ request()->routeIs('departemen.index') ? 'aktif' : '' }}">Data Departemen</a>
            <a href="{{ route('departemen.create') }}"
               class="{{ request()->routeIs('departemen.create', 'departemen.edit') ? 'aktif' : '' }}">Tambah Departemen</a>
        </nav>
    </header>

    <main>
        @if (session('sukses'))
            <div class="alert alert-sukses">{{ session('sukses') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
