<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Manajemen Aset PC</title>
    <link rel="stylesheet" href="style.css">
    <style>
        html, body { height: 100%; margin: 0; padding: 0; }
        body { display: flex; flex-direction: column; }
        header { padding: 14px 24px 0; background: #fff; border-bottom: 1px solid #d1d5db; }
        header h1 { margin: 0 0 10px; font-size: 20px; }
        nav a { display: inline-block; margin-right: 6px; padding: 8px 14px; color: #6b7280; text-decoration: none; border-bottom: 3px solid transparent; }
        nav a:hover { color: #1f2937; }
        nav a.aktif { color: #2563eb; font-weight: 600; border-bottom-color: #2563eb; }
        iframe { flex: 1; width: 100%; border: 0; }
    </style>
</head>
<body>
    <header>
        <h1>Sistem Manajemen Aset PC</h1>
        <nav>
            <a href="aset_list.php" target="konten" class="aktif">Data Aset</a>
            <a href="aset_form.php" target="konten">Tambah Aset</a>
            <a href="departemen_list.php" target="konten">Data Departemen</a>
            <a href="departemen_form.php" target="konten">Tambah Departemen</a>
        </nav>
    </header>

    <iframe name="konten" src="aset_list.php" title="Konten"></iframe>

    <script>
        // Tandai menu yang sedang aktif
        document.querySelectorAll('nav a').forEach(function (a) {
            a.addEventListener('click', function () {
                document.querySelectorAll('nav a').forEach(function (x) { x.classList.remove('aktif'); });
                a.classList.add('aktif');
            });
        });
    </script>
</body>
</html>