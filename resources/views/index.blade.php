<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Provit Farm Village</title>

    <!-- Google Fonts: Playfair Display & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vanilla CSS Eksternal via asset() -->
    <link rel="stylesheet" href="{{ asset('css/souvenir.css') }}">
</head>
<body>
    @include('layouts.navbar')

    {{-- Isi body lainnya --}}

    @php
        $souvenirs = [
            [
                'image' => 'images/souvenir/susu-kambing-fresh.jpg',
                'title' => 'Susu Kambing Segar',
                'description' => 'Susu kambing dari peternakan sendiri, dikemas botol praktis.',
                'badge' => 'Cek harga di lokasi',
            ],
            [
                'image' => 'images/souvenir/baju.jpg',
                'title' => 'Baju Kambing',
                'description' => 'Kaos EtaFresh untuk anak dan dewasa.',
                'badge' => 'Cek harga di lokasi',
            ],
            [
                'image' => 'images/souvenir/merchandise-boneka.jpg',
                'title' => 'Merchandise Boneka',
                'description' => 'Gantungan kunci, dan boneka bergambar maskot Burung Hantu & alpaka.',
                'badge' => 'Cek harga di lokasi',
            ],
            [
                'image' => 'images/souvenir/susu-kambing-kotak.jpg',
                'title' => 'Susu Kambing Kotak',
                'description' => 'Susu kambing kotak Fresh simple.',
                'badge' => 'Cek harga di lokasi',
            ],
        ];
    @endphp

    <section class="souvenir-section" id="souvenir">
        <div class="souvenir-container">
            <header class="souvenir-header">
                <span class="souvenir-eyebrow">SOUVENIR &amp; OLEH-OLEH</span>
                <h2 class="souvenir-title">Bawa pulang kenangan dari Provit Farm<br>Village</h2>
                <p class="souvenir-subtitle">Olahan susu kambing dan merchandise khas Provit, tersedia langsung di lokasi.</p>
            </header>

            <div class="souvenir-grid">
                @foreach ($souvenirs as $item)
                    <article class="souvenir-card">
                        <div class="souvenir-card-img-wrapper">
                            <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" class="souvenir-card-img" loading="lazy">
                        </div>
                        <div class="souvenir-card-body">
                            <h3 class="souvenir-card-title">{{ $item['title'] }}</h3>
                            <p class="souvenir-card-desc">{{ $item['description'] }}</p>
                            <div class="souvenir-card-footer">
                                <span class="souvenir-badge">{{ $item['badge'] }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @include('layouts.footer')
</body>
</html>