<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Lihat promo spesial kunjungan keluarga dan pelajar di Provit Farm Village.">
    <title>Promo — Provit Farm Village</title>
    <link rel="stylesheet" href="{{ asset('css/promo.css') }}">
</head>
<body>
    @include('layouts.navbar')

    <main class="promo-page">
        @include('partials.promo-showcase')
    </main>

    @include('layouts.footer')

    <script src="{{ asset('js/promo.js') }}" defer></script>
</body>
</html>
