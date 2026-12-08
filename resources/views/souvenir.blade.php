<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provit Farm Village - Souvenir & Oleh-Oleh</title>
    
    <!-- Google Fonts: Playfair Display (Serif) & Plus Jakarta Sans (Sans-Serif) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Vite Helper untuk meload vanilla CSS eksternal -->
    @vite(['resources/css/souvenir.css'])
    <link rel="stylesheet" href="{{ asset('css/animasi.css') }}">
</head>
<body>

    @php
        // Data card dinamis agar code rapi dan tidak duplikasi manual
        $souvenirs = [
            [
                'image' => 'images/souvenir/susu-segar.jpg', // taruh di public/images/souvenir/...
                'title' => 'Susu Kambing Segar',
                'description' => 'Susu kambing dari peternakan sendiri, dikemas botol praktis.',
                'badge' => 'Cek harga di lokasi',
            ],
            [
                'image' => 'images/souvenir/baju-kambing.jpg',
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
                'image' => 'images/souvenir/susu-kotak.jpg',
                'title' => 'Susu Kambing Kotak',
                'description' => 'Susu kambing kotak Fresh simple.',
                'badge' => 'Cek harga di lokasi',
            ],
        ];
    @endphp

    <section class="souvenir-section">
        <div class="souvenir-container">
            
            <!-- Header Section -->
            <header class="souvenir-header">
                <span class="souvenir-eyebrow">SOUVENIR & OLEH-OLEH</span>
                <h2 class="souvenir-title">Bawa pulang kenangan dari Provit Farm<br>Village</h2>
                <p class="souvenir-subtitle">Olahan susu kambing dan merchandise khas Provit, tersedia langsung di lokasi.</p>
            </header>

            <!-- Grid Cards -->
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

    <script src="{{ asset('js/animasi.js') }}"></script>
</body>
</html>