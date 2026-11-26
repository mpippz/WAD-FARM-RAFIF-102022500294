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
        <div class="header-atas">
            <h1>Sistem Manajemen Aset PC</h1>

            @auth
                <div class="info-user">
                    <span>{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-link">Logout</button>
                    </form>
                </div>
            @endauth
        </div>

        @auth
            <nav>
            </nav>
        @endauth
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
