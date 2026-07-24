<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Öğrenci Kayıt Sistemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('ogrenciler.index') }}">Öğrenci Kayıt Sistemi</a>
        </div>
    </nav>

    <div class="container">
        @if (session('basari'))
            <div class="alert alert-success">
                {{ session('basari') }}
            </div>
        @endif

        @yield('icerik')
    </div>
</body>
</html>
