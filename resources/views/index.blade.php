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

    <!-- Vanilla CSS Eksternal Gabungan -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animasi.css') }}">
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

        $ticketPackages = [
            [
                'key' => 'sapera',
                'name' => 'Tiket Reguler (Sapera)',
                'tag' => 'Reguler',
                'weekday_price' => $ticketPrices->get('Tiket Reguler (Sapera)')->weekday_price,
                'weekend_price' => $ticketPrices->get('Tiket Reguler (Sapera)')->weekend_price,
                'benefits' => 'Kolam renang · Edukasi pemerahan susu kambing · Animal Show',
            ],
            [
                'key' => 'anglo',
                'name' => 'Tiket Paket Anglo',
                'tag' => 'Paket Terusan',
                'weekday_price' => $ticketPrices->get('Tiket Paket Anglo')->weekday_price,
                'weekend_price' => $ticketPrices->get('Tiket Paket Anglo')->weekend_price,
                'benefits' => 'Kolam renang · Edukasi pemerahan susu kambing · Animal Show · Animal feeding (1 pcs pakan ikan/kambing/burung) · 1 pcs dot susu anak kambing',
            ],
            [
                'key' => 'merino',
                'name' => 'Tiket Paket Merino',
                'tag' => 'Paket Terusan',
                'weekday_price' => $ticketPrices->get('Tiket Paket Merino')->weekday_price,
                'weekend_price' => $ticketPrices->get('Tiket Paket Merino')->weekend_price,
                'benefits' => 'Kolam renang · Edukasi pemerahan susu kambing · Animal Show · Animal feeding (3 pcs pakan ikan/kambing/burung) · 1 pcs dot susu anak kambing · Free PYGMY Playground',
            ],
        ];
    @endphp

    <section id="beranda" class="hero-top-section" aria-label="Beranda Provit Farm Village">
    {{-- 1. Hero Utama --}}
        <div class="pfv-hero" style="--hero-bg: url('{{ asset('images/hero-provit.png') }}');">
            <div class="pfv-hero__overlay"></div>

            <div class="pfv-hero__content">
                <span class="pfv-hero__badge">SUMBANG, BANYUMAS &middot; KAKI GUNUNG SLAMET</span>

                <h1 class="pfv-hero__title">
                    Belajar, bermain, dan menikmati susu kambing segar
                </h1>

                <p class="pfv-hero__desc">
                    Agrowisata terpadu bergaya pedesaan Belanda &mdash; tempat keluarga belajar dunia peternakan, bertemu satwa jinah, dan bermain puas di udara segar.
                </p>

                <div class="pfv-hero__actions">
                    <a href="#tiket" class="pfv-btn pfv-btn--terracotta">Beli Tiket Online</a>
                    <a href="#wahana" class="pfv-btn pfv-btn--ghost">Lihat Wahana</a>
                </div>

                <div class="pfv-hero__info-bar" role="region" aria-label="Informasi kunjungan">
                    <div class="pfv-info-item">
                        <span class="pfv-info-item__label">JAM BUKA</span>
                        <strong class="pfv-info-item__value">Setiap hari, 08.00 &ndash; 17.00 WIB</strong>
                    </div>

                    <div class="pfv-info-item">
                        <span class="pfv-info-item__label">SHOW PEMERAHAN</span>
                        <strong class="pfv-info-item__value">Setiap hari, 09.00 &ndash; 16.00 WIB</strong>
                    </div>

                    <div class="pfv-info-item">
                        <span class="pfv-info-item__label">LOKASI</span>
                        <strong class="pfv-info-item__value">Ciberem, Sumbang, Banyumas</strong>
                    </div>

                    <div class="pfv-info-item">
                        <span class="pfv-info-item__label">TIKET MULAI</span>
                        <strong class="pfv-info-item__value">Rp10.000 / orang</strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. Banner Rombongan & Info/Promo --}}
        <div class="pfv-group-banner-wrap">
            <div
                class="pfv-group-banner"
                id="pfv-group-carousel"
                role="region"
                aria-roledescription="carousel"
                aria-label="Galeri foto Provit Farm Village"
                tabindex="0"
            >
                <div class="pfv-group-banner__left">
                    <span class="pfv-group-banner__pill">PAKET ROMBONGAN</span>

                    <h2 class="pfv-group-banner__title">
                        Rombongan sekolah &amp; komunitas? Nikmati harga grup spesial.
                    </h2>

                    <p class="pfv-group-banner__desc">
                        Paket kunjungan edukasi: show pemerahan susu kambing, tur mini zoo, dan area bermain untuk satu rombongan.
                    </p>

                    <div class="pfv-group-banner__actions">
                        <a href="#reservasi-rombongan" class="pfv-btn pfv-btn--light">Ajukan Reservasi Rombongan</a>
                        <a href="#tiket" class="pfv-btn pfv-btn--outline-light">Lihat Info &amp; Promo</a>
                    </div>
                </div>

                <div class="pfv-group-banner__right" data-anim="none">
                    <img
                        src="{{ asset('images/rombongan-domba.png') }}"
                        alt="Kunjungan edukasi rombongan di Provit Farm Village"
                        class="pfv-group-banner__img is-active"
                        width="680"
                        height="510"
                        decoding="async"
                        fetchpriority="high"
                    />
                    <img
                        src="{{ asset('images/rombongan-domba.png') }}"
                        alt=""
                        class="pfv-group-banner__img"
                        width="680"
                        height="510"
                        decoding="async"
                        aria-hidden="true"
                    />
                    <button
                        type="button"
                        class="pfv-carousel-arrow pfv-carousel-arrow--previous"
                        data-direction="previous"
                        aria-label="Slide sebelumnya"
                        aria-controls="pfv-group-carousel"
                    >
                        <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24">
                            <path d="m14 18-6-6 6-6"></path>
                        </svg>
                    </button>
                    <button
                        type="button"
                        class="pfv-carousel-arrow pfv-carousel-arrow--next"
                        data-direction="next"
                        aria-label="Slide berikutnya"
                        aria-controls="pfv-group-carousel"
                    >
                        <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24">
                            <path d="m10 18 6-6-6-6"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="pfv-carousel-dots" aria-label="Indikator banner">
                <button type="button" class="pfv-carousel-dot is-active" data-slide="0" aria-label="Slide 1" aria-pressed="true"></button>
                <button type="button" class="pfv-carousel-dot" data-slide="1" aria-label="Slide 2" aria-pressed="false"></button>
                <button type="button" class="pfv-carousel-dot" data-slide="2" aria-label="Slide 3" aria-pressed="false"></button>
            </div>
        </div>
    </section>

    <section id="tentang-kami" class="about-section" aria-labelledby="about-heading">
        <div class="about-container">
            {{-- Kolom Kiri: Foto Dinding Lumut & Logo Provit Farm Village --}}
            <div class="about-media">
                <img
                    src="{{ asset('images/tentang-provit-wall.jpg') }}"
                    alt="Dinding lumut dan logo Provit Farm Village di Sumbang, Banyumas"
                    class="about-media__img"
                />
            </div>

            {{-- Kolom Kanan: Konten Tentang Kami, Statistik, Visi & Poin Unggulan --}}
            <div class="about-content">
                <span class="about-eyebrow">TENTANG KAMI</span>

                <h2 id="about-heading" class="about-title">
                    Desa peternakan kecil di kaki Gunung Slamet
                </h2>

                <p class="about-desc">
                    Provit Farm Village adalah destinasi agrowisata terpadu di Sumbang, Banyumas, yang memadukan keasrian alam dengan edukasi dan rekreasi ramah keluarga. Jelajahi dunia peternakan modern lewat edukasi pengolahan susu kambing Sapera &mdash; ras unggul silangan Etawa betina (India) dan Sanen jantan (Swiss) &mdash; dari proses pemerahan hingga mencicipi hasilnya langsung.
                </p>

                <div class="about-stats" role="list" aria-label="Highlight Provit Farm Village">
                    <div class="about-stat-card" role="listitem">
                        <strong class="about-stat-card__value">2,5 ha</strong>
                        <span class="about-stat-card__label">Lahan bergaya peternakan Belanda</span>
                    </div>

                    <div class="about-stat-card" role="listitem">
                        <strong class="about-stat-card__value">Sapera</strong>
                        <span class="about-stat-card__label">Kambing silangan Etawa &times; Sanen</span>
                    </div>

                    <div class="about-stat-card" role="listitem">
                        <strong class="about-stat-card__value">Tiap hari</strong>
                        <span class="about-stat-card__label">Buka 08.00 &ndash; 17.00 WIB</span>
                    </div>
                </div>

                <div class="about-vision-card">
                    <span class="about-vision-card__label">VISI</span>
                    <blockquote class="about-vision-card__quote">
                        Menjadi pusat eduwisata peternakan terpadu yang memadukan rekreasi, edukasi, dan pemberdayaan masyarakat.
                    </blockquote>
                </div>

                <ul class="about-highlights">
                    <li class="about-highlights__item">
                        <span class="about-highlights__dot" aria-hidden="true"></span>
                        <span>Edukasi interaktif tentang dunia peternakan untuk anak &amp; keluarga</span>
                    </li>
                    <li class="about-highlights__item">
                        <span class="about-highlights__dot" aria-hidden="true"></span>
                        <span>Memberdayakan UMKM dan membuka lapangan kerja warga sekitar</span>
                    </li>
                    <li class="about-highlights__item">
                        <span class="about-highlights__dot" aria-hidden="true"></span>
                        <span>Rekreasi ramah keluarga di suasana pedesaan yang nyaman &amp; sehat</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <section id="wahana" class="facilities-section" aria-labelledby="facilities-heading">
        <div class="facilities-container">
            <header class="facilities-header">
                <span class="facilities-eyebrow">WAHANA &amp; FASILITAS</span>
                <h2 id="facilities-heading" class="facilities-title">
                    Satu hari penuh keseruan untuk seluruh keluarga
                </h2>
                <p class="facilities-subtitle">
                    Belajar langsung dari peternak, bertemu satwa jinah, lalu bermain dan bersantai di tengah udara sejuk pedesaan.
                </p>
            </header>

            <div class="facilities-grid">
                {{-- Kartu 1: Edukasi Pemerahan Kambing --}}
                <article class="facility-card">
                    <div class="facility-card__media">
                        <img
                            src="{{ asset('images/wahana-pemerahan.jpg') }}"
                            alt="Edukasi Pemerahan Kambing dan Animal Show di Provit Farm Village"
                            class="facility-card__img"
                        />
                    </div>
                    <div class="facility-card__body">
                        <h3 class="facility-card__title">Edukasi Pemerahan Kambing</h3>
                        <p class="facility-card__desc">
                            Saksikan langsung pemerahan kambing Etawa &amp; Sanen, lalu cicipi susu segar yang sudah steril.
                        </p>
                        <span class="facility-card__badge">Setiap hari 09.00 &ndash; 16.00</span>
                    </div>
                </article>

                {{-- Kartu 2: Mini Zoo --}}
                <article class="facility-card">
                    <div class="facility-card__media">
                        <img
                            src="{{ asset('images/wahana-mini-zoo.jpg') }}"
                            alt="Area Mini Zoo dan pemberian pakan satwa di Provit Farm Village"
                            class="facility-card__img"
                        />
                    </div>
                    <div class="facility-card__body">
                        <h3 class="facility-card__title">Mini Zoo</h3>
                        <p class="facility-card__desc">
                            Bertemu kelinci, burung, ayam langka, hingga reptil seperti iguana &mdash; aman dan ramah anak.
                        </p>
                        <span class="facility-card__badge">Termasuk tiket masuk</span>
                    </div>
                </article>

                {{-- Kartu 3: Playground & Kolam Anak --}}
                <article class="facility-card">
                    <div class="facility-card__media">
                        <img
                            src="{{ asset('images/wahana-playground.png') }}"
                            alt="Playground dan Kolam Anak di Provit Farm Village"
                            class="facility-card__img"
                        />
                    </div>
                    <div class="facility-card__body">
                        <h3 class="facility-card__title">Playground &amp; Kolam Anak</h3>
                        <p class="facility-card__desc">
                            Arena bermain dan kolam renang anak yang aman agar si kecil bermain sepuasnya.
                        </p>
                        <span class="facility-card__badge">Playground Rp25.000 / anak</span>
                    </div>
                </article>

                {{-- Kartu 4: Spot Foto Rumah Warna-warni --}}
                <article class="facility-card">
                    <div class="facility-card__media">
                        <img
                            src="{{ asset('images/wahana-spot-foto.jpg') }}"
                            alt="Spot Foto Rumah Warna-warni bergaya pedesaan di Provit Farm Village"
                            class="facility-card__img"
                        />
                    </div>
                    <div class="facility-card__body">
                        <h3 class="facility-card__title">Spot Foto Rumah Warna-warni</h3>
                        <p class="facility-card__desc">
                            Rumah-rumah mungil berwarna cerah dan ikon kambing ramah &mdash; latar favorit untuk foto keluarga.
                        </p>
                        <span class="facility-card__badge">Cocok untuk foto keluarga</span>
                    </div>
                </article>
            </div>
        </div>
    </section>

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

    <!-- Pemilihan Tiket di Bawah Souvenir -->
    <section class="ticket-section" id="tiket">
        <div class="ticket-container">
            <header class="ticket-header">
                <span class="ticket-eyebrow">TIKET ONLINE</span>
                <h2 class="ticket-title">Pesan tiket online &amp; ajukan reservasi<br>rombongan</h2>
                <p class="ticket-subtitle">Pilih paket tiket dan tanggal, tentukan jumlah pengunjung, dan kirim pesanan — konfirmasi cepat lewat WhatsApp.</p>

                <div class="ticket-steps" aria-label="Langkah pemesanan">
                    <span class="ticket-step is-active">
                        <span class="ticket-step__num">1</span>
                        <span>Pilih paket &amp; tanggal</span>
                    </span>
                    <span class="ticket-step__arrow" aria-hidden="true">&rarr;</span>
                    <span class="ticket-step">
                        <span class="ticket-step__num">2</span>
                        <span>Isi data pengunjung</span>
                    </span>
                    <span class="ticket-step__arrow" aria-hidden="true">&rarr;</span>
                    <span class="ticket-step">
                        <span class="ticket-step__num">3</span>
                        <span>Bayar &amp; verifikasi</span>
                    </span>
                </div>
            </header>

            <div class="ticket-booking-grid">
                <!-- Kolom Kiri: Pemesanan Tiket Individu / Keluarga -->
                <form id="individual-ticket-form" class="ticket-card-light" method="POST" action="{{ url('tiket/pembayaran') }}">
                    @csrf

                    <div class="ticket-card__top">
                        <div>
                            <h3 class="ticket-card__heading">Pesan Tiket Online</h3>
                            <p class="ticket-card__subheading">Individu &amp; keluarga — bayar online</p>
                        </div>
                        <span class="ticket-pill-badge">INDIVIDU</span>
                    </div>

                    <!-- Pilih Jenis Tiket -->
                    <span class="ticket-field-label">Pilih jenis tiket</span>
                    <div class="ticket-package-list" role="radiogroup" aria-label="Pilih jenis tiket">
                        @foreach ($ticketPackages as $index => $pkg)
                            <button
                                type="button"
                                class="ticket-package-option {{ $index === 0 ? 'is-selected' : '' }}"
                                data-package-key="{{ $pkg['key'] }}"
                                data-package-name="{{ $pkg['name'] }}"
                                data-weekday="{{ $pkg['weekday_price'] }}"
                                data-weekend="{{ $pkg['weekend_price'] }}"
                            >
                                <div class="ticket-package-option__head">
                                    <span class="ticket-package-option__name">{{ $pkg['name'] }}</span>
                                    <span class="ticket-package-option__tag">{{ $pkg['tag'] }}</span>
                                </div>
                                <div class="ticket-package-option__prices">
                                    <span class="ticket-package-option__price">
                                        Weekday: <strong>Rp{{ number_format($pkg['weekday_price'], 0, ',', '.') }}</strong>
                                    </span>
                                    <span class="ticket-package-option__price">
                                        Weekend &amp; Public Holiday: <strong>Rp{{ number_format($pkg['weekend_price'], 0, ',', '.') }}</strong>
                                    </span>
                                </div>
                                <p class="ticket-package-option__benefits">{{ $pkg['benefits'] }}</p>
                            </button>
                        @endforeach
                    </div>

                    <input type="hidden" id="selected-package" name="ticket_package" value="Tiket Reguler (Sapera)">
                    <input type="hidden" id="selected-day-type" name="day_type" value="weekday">

                    <!-- Pilihan Hari (Weekday / Weekend & Public Holiday) -->
                    <div class="day-type-grid">
                        <button type="button" id="btn-day-weekday" class="day-type-card is-active" data-day="weekday">
                            <span class="day-type-card__label">Weekday</span>
                            <span id="price-weekday-display" class="day-type-card__price">Rp{{ number_format($ticketPackages[0]['weekday_price'], 0, ',', '.') }}</span>
                            <span class="day-type-card__unit">per orang</span>
                        </button>

                        <button type="button" id="btn-day-weekend" class="day-type-card" data-day="weekend">
                            <span class="day-type-card__label">Weekend &amp; Public Holiday</span>
                            <span id="price-weekend-display" class="day-type-card__price">Rp{{ number_format($ticketPackages[0]['weekend_price'], 0, ',', '.') }}</span>
                            <span class="day-type-card__unit">per orang</span>
                        </button>
                    </div>

                    <!-- Tanggal Kunjungan -->
                    <div class="ticket-form-group">
                        <label for="visit-date" class="ticket-field-label">Tanggal kunjungan</label>
                        <input type="date" id="visit-date" name="visit_date" class="ticket-input" required>
                    </div>

                    <!-- Jumlah Tiket -->
                    <div class="counter-box">
                        <span class="counter-box__label">Jumlah tiket</span>
                        <div class="counter-box__controls">
                            <button type="button" class="counter-btn" data-target="ticket-qty" data-delta="-1" aria-label="Kurangi jumlah tiket">&minus;</button>
                            <span id="ticket-qty-display" class="counter-value">1</span>
                            <button type="button" class="counter-btn" data-target="ticket-qty" data-delta="1" aria-label="Tambah jumlah tiket">+</button>
                        </div>
                        <input type="hidden" id="ticket-qty" name="quantity" value="1">
                    </div>

                    <!-- Nama PIC -->
                    <div class="ticket-form-group">
                        <label for="buyer-pic-name" class="ticket-field-label">Nama penanggung jawab (PIC)</label>
                        <input
                            type="text"
                            id="buyer-pic-name"
                            name="pic_name"
                            class="ticket-input"
                            value="{{ old('pic_name') }}"
                            placeholder="Contoh: Budi Santoso"
                            required
                        >
                    </div>

                    <!-- No. WhatsApp -->
                    <div class="ticket-form-group">
                        <label for="buyer-whatsapp" class="ticket-field-label">No. WhatsApp</label>
                        <input
                            type="tel"
                            id="buyer-whatsapp"
                            name="whatsapp"
                            class="ticket-input"
                            placeholder="+62 8xx-xxxx-xxxx"
                            required
                        >
                    </div>

                    <!-- Estimasi Total -->
                    <div class="ticket-total-row">
                        <span class="ticket-total-row__label">Estimasi total</span>
                        <span id="ticket-total-display" class="ticket-total-row__amount">Rp20.000</span>
                    </div>

                    <button type="submit" class="btn-ticket-submit">Lanjut ke Pembayaran</button>

                    <p class="ticket-footnote">*Harga sesuai daftar tiket Provit Farm Village (Weekday &amp; Weekend/Public Holiday).</p>
                </form>

                <!-- Kolom Kanan: Reservasi Rombongan -->
                <form id="group-reservation-form" class="ticket-card-dark" method="POST" action="{{ route('group-reservations.store') }}">
                    @csrf

                    <div class="ticket-card__top">
                        <div>
                            <h3 class="ticket-card__heading">Reservasi Rombongan</h3>
                            <p class="ticket-card__subheading">Sekolah, komunitas, dan keluarga besar</p>
                        </div>
                        <span class="ticket-pill-badge ticket-pill-badge--terracotta">HARGA SPESIAL</span>
                    </div>

                    @if (session('group_reservation_success'))
                        <div class="group-alert group-alert--success" role="status">
                            {{ session('group_reservation_success') }}
                        </div>
                    @endif

                    @if ($errors->hasAny(['institution_name', 'group_type', 'visit_date', 'participants', 'pic_name', 'whatsapp']))
                        <div class="group-alert group-alert--error" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    @php $selectedGroupType = old('group_type', 'Sekolah'); @endphp
                    <input type="hidden" id="group-category" name="group_type" value="{{ $selectedGroupType }}">
                    <div class="group-type-pills" role="group" aria-label="Jenis rombongan">
                        <button type="button" class="group-type-pill {{ $selectedGroupType === 'Sekolah' ? 'is-active' : '' }}" data-group="Sekolah">Sekolah</button>
                        <button type="button" class="group-type-pill {{ $selectedGroupType === 'Komunitas' ? 'is-active' : '' }}" data-group="Komunitas">Komunitas</button>
                        <button type="button" class="group-type-pill {{ $selectedGroupType === 'Keluarga besar' ? 'is-active' : '' }}" data-group="Keluarga besar">Keluarga besar</button>
                    </div>

                    <div class="ticket-form-group">
                        <label for="group-institution" class="ticket-field-label">Nama instansi / komunitas</label>
                        <input
                            type="text"
                            id="group-institution"
                            name="institution_name"
                            class="ticket-input"
                            value="{{ old('institution_name') }}"
                            placeholder="Contoh: SD Negeri 1 Purwokerto"
                            required
                        >
                    </div>

                    <div class="ticket-row-2col">
                        <div class="ticket-form-group">
                            <label for="group-date" class="ticket-field-label">Tanggal kunjungan</label>
                            <input
                                type="date"
                                id="group-date"
                                name="visit_date"
                                class="ticket-input"
                                value="{{ old('visit_date') }}"
                                min="{{ now()->toDateString() }}"
                                required
                            >
                        </div>

                        <div class="ticket-form-group">
                            <label for="group-participants" class="ticket-field-label">Jumlah peserta</label>
                            <input
                                type="number"
                                id="group-participants"
                                name="participants"
                                min="10"
                                class="ticket-input"
                                value="{{ old('participants') }}"
                                placeholder="Contoh: 40"
                                required
                            >
                        </div>
                    </div>

                    <div class="ticket-form-group">
                        <label for="group-pic" class="ticket-field-label">Nama penanggung jawab (PIC)</label>
                        <input
                            type="text"
                            id="group-pic"
                            name="pic_name"
                            class="ticket-input"
                            value="{{ old('pic_name') }}"
                            placeholder="Contoh: Bu Rina"
                            required
                        >
                    </div>

                    <div class="ticket-form-group">
                        <label for="group-whatsapp" class="ticket-field-label">No. WhatsApp penanggung jawab</label>
                        <input
                            type="tel"
                            id="group-whatsapp"
                            name="whatsapp"
                            class="ticket-input"
                            value="{{ old('whatsapp') }}"
                            placeholder="+62 8xx-xxxx-xxxx"
                            required
                        >
                    </div>

                    <div class="group-perks-box">
                        <ul class="group-perks-list">
                            <li>Paket edukasi: show pemerahan &amp; tur mini zoo</li>
                            <li>Reservasi diverifikasi oleh petugas ticketing</li>
                            <li>Konfirmasi harga grup via WhatsApp</li>
                        </ul>
                    </div>

                    <button type="submit" class="btn-group-submit">Ajukan Reservasi</button>
                </form>
            </div>
        </div>
    </section>

    <section id="kritik-saran" class="feedback-section">
        <div class="feedback-container">
            <div class="feedback-copy">
                <span class="feedback-eyebrow">KRITIK &amp; SARAN</span>
                <h2 class="feedback-heading">Pengalamanmu membantu kami tumbuh</h2>
                <p class="feedback-desc">
                    Ceritakan kesan, masukan, atau pertanyaan setelah berkunjung. Tim kami membaca setiap pesan dan menghubungi nomor yang dicantumkan.
                </p>
                <div class="feedback-note">
                    <span class="feedback-note__dot" aria-hidden="true"></span>
                    <span>Tanggapan kami kirimkan melalui nomor HP / WhatsApp yang Anda cantumkan.</span>
                </div>
            </div>

            <form action="{{ route('feedback.store') }}" method="POST" class="feedback-card" id="public-feedback-form">
                @csrf

                @if (session('feedback_success'))
                    <div class="feedback-alert feedback-alert--success">
                        {{ session('feedback_success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="feedback-alert feedback-alert--error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="feedback-type-group" role="group" aria-label="Jenis pesan">
                    @php
                        $selectedType = old('type', 'Kritik');
                    @endphp
                    <input type="hidden" name="type" id="feedback-type-input" value="{{ $selectedType }}">

                    @foreach (['Kritik', 'Saran', 'Pertanyaan'] as $jenis)
                        <button
                            type="button"
                            class="feedback-type-btn {{ $selectedType === $jenis ? 'is-active' : '' }}"
                            data-type="{{ $jenis }}"
                        >
                            {{ $jenis }}
                        </button>
                    @endforeach
                </div>

                <div class="feedback-row">
                    <div class="feedback-field">
                        <label for="feedback-name" class="feedback-label">Nama</label>
                        <input
                            type="text"
                            id="feedback-name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Nama lengkap"
                            class="feedback-input"
                            required
                        >
                    </div>

                    <div class="feedback-field">
                        <label for="feedback-phone" class="feedback-label">No. HP / WhatsApp</label>
                        <input
                            type="tel"
                            id="feedback-phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="Contoh: 081234567890"
                            class="feedback-input"
                            required
                        >
                    </div>
                </div>

                <div class="feedback-field">
                    <label for="feedback-message" class="feedback-label">Pesan</label>
                    <textarea
                        id="feedback-message"
                        name="message"
                        rows="4"
                        placeholder="Tulis kritik, saran, atau pertanyaanmu di sini..."
                        class="feedback-textarea"
                        required
                    >{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="feedback-submit-btn">
                    Kirim Pesan
                </button>
            </form>
        </div>
    </section>

    @php
        $locationAddress = 'Penariban, Ciberem, Sumbang, Kabupaten Banyumas, Jawa Tengah 53183';
        $locationQuery = 'Provit Farm Village, ' . $locationAddress;
        $mapSearchUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($locationQuery);
        $mapEmbedUrl = 'https://maps.google.com/maps?q=' . urlencode($locationQuery) . '&z=15&output=embed';
    @endphp

    <section id="lokasi" class="location-section" aria-labelledby="location-heading">
        <div class="location-container">
            <div class="location-card">
                <span class="location-eyebrow">LOKASI &amp; KONTAK</span>
                <h2 id="location-heading" class="location-heading">Kunjungi kami di Sumbang, Banyumas</h2>

                <dl class="location-details">
                    <div class="location-detail">
                        <dt>Alamat</dt>
                        <dd>{{ $locationAddress }}</dd>
                    </div>
                    <div class="location-detail">
                        <dt>Jam buka</dt>
                        <dd>Setiap hari, 08.00 &ndash; 17.00 WIB</dd>
                    </div>
                    <div class="location-detail">
                        <dt>WhatsApp</dt>
                        <dd><a href="https://wa.me/6285189992121">+62 851-8999-2121</a></dd>
                    </div>
                    <div class="location-detail">
                        <dt>Instagram &amp; TikTok</dt>
                        <dd>
                            <a href="https://instagram.com/provitland" target="_blank" rel="noopener noreferrer">@provitland</a>
                            <span aria-hidden="true">&middot;</span>
                            <a href="https://tiktok.com/@provitland" target="_blank" rel="noopener noreferrer">@provitland</a>
                        </dd>
                    </div>
                </dl>

                <div class="location-actions">
                    <a class="location-button location-button--primary" href="{{ $mapSearchUrl }}" target="_blank" rel="noopener noreferrer">
                        Buka di Google Maps
                    </a>
                    <a class="location-button location-button--outline" href="https://wa.me/6285189992121" target="_blank" rel="noopener noreferrer">
                        Chat WhatsApp
                    </a>
                </div>
            </div>

            <figure class="location-photo">
                <img
                    src="{{ asset('images/wahana-spot-foto.jpg') }}"
                    alt="Area foto warna-warni di Provit Farm Village"
                    loading="lazy"
                >
            </figure>

            <div class="location-map">
                <iframe
                    src="{{ $mapEmbedUrl }}"
                    title="Peta lokasi Provit Farm Village"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                ></iframe>
                <span class="location-map__label" aria-hidden="true">Provit Farm Village</span>
            </div>
        </div>
    </section>

@include('layouts.footer')

<script>
    (function () {
        const packageButtons = document.querySelectorAll('.ticket-package-option');
        const dayButtons = document.querySelectorAll('.day-type-card');
        const selectedPackageInput = document.getElementById('selected-package');
        const selectedDayInput = document.getElementById('selected-day-type');
        const priceWeekdayDisplay = document.getElementById('price-weekday-display');
        const priceWeekendDisplay = document.getElementById('price-weekend-display');
        const ticketQtyInput = document.getElementById('ticket-qty');
        const ticketQtyDisplay = document.getElementById('ticket-qty-display');
        const ticketTotalDisplay = document.getElementById('ticket-total-display');

        const selectedPackageButton = document.querySelector('.ticket-package-option.is-selected');
        let currentWeekdayPrice = parseInt(selectedPackageButton?.dataset.weekday || '0', 10);
        let currentWeekendPrice = parseInt(selectedPackageButton?.dataset.weekend || '0', 10);
        let currentDay = 'weekday';

        function formatRupiah(amount) {
            return 'Rp' + Number(amount).toLocaleString('id-ID');
        }

        function updateTotal() {
            if (!ticketQtyInput) return;
            const qty = Math.max(1, parseInt(ticketQtyInput.value, 10) || 1);
            const unitPrice = currentDay === 'weekend' ? currentWeekendPrice : currentWeekdayPrice;

            if (ticketQtyDisplay) ticketQtyDisplay.textContent = qty;
            if (ticketTotalDisplay) ticketTotalDisplay.textContent = formatRupiah(unitPrice * qty);
        }

        packageButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                packageButtons.forEach((b) => b.classList.remove('is-selected'));
                btn.classList.add('is-selected');

                currentWeekdayPrice = parseInt(btn.dataset.weekday, 10) || 0;
                currentWeekendPrice = parseInt(btn.dataset.weekend, 10) || 0;
                if (selectedPackageInput) selectedPackageInput.value = btn.dataset.packageName || '';

                if (priceWeekdayDisplay) priceWeekdayDisplay.textContent = formatRupiah(currentWeekdayPrice);
                if (priceWeekendDisplay) priceWeekendDisplay.textContent = formatRupiah(currentWeekendPrice);

                updateTotal();
            });
        });

        dayButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                dayButtons.forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');

                currentDay = btn.dataset.day || 'weekday';
                if (selectedDayInput) selectedDayInput.value = currentDay;
                updateTotal();
            });
        });

        document.querySelectorAll('.counter-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (!ticketQtyInput) return;
                const delta = parseInt(btn.dataset.delta, 10) || 0;
                const nextVal = Math.max(1, (parseInt(ticketQtyInput.value, 10) || 1) + delta);
                ticketQtyInput.value = nextVal;
                updateTotal();
            });
        });

        const groupPills = document.querySelectorAll('#group-reservation-form .group-type-pill, .group-type-pill');
        const groupCategoryInput = document.getElementById('group-category');

        groupPills.forEach((pill) => {
            pill.addEventListener('click', () => {
                const value = pill.dataset.group || 'Sekolah';
                if (groupCategoryInput) groupCategoryInput.value = value;
                groupPills.forEach((p) => p.classList.toggle('is-active', p === pill));
            });
        });

        updateTotal();
    })();

    document.addEventListener('DOMContentLoaded', () => {
        const typeInput = document.getElementById('feedback-type-input');
        const typeBtns = document.querySelectorAll('.feedback-type-btn');

        typeBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const chosen = btn.dataset.type;
                if (typeInput) typeInput.value = chosen;
                typeBtns.forEach((b) => b.classList.toggle('is-active', b === btn));
            });
        });
    });

    document.addEventListener('DOMContentLoaded', () => {
        const slides = [
            {
                pill: 'PAKET ROMBONGAN',
                title: 'Rombongan sekolah & komunitas? Nikmati harga grup spesial.',
                desc: 'Paket kunjungan edukasi: show pemerahan susu kambing, tur mini zoo, dan area bermain untuk satu rombongan.',
                img: "{{ asset('images/rombongan-domba.png') }}",
                alt: 'Kunjungan edukasi rombongan di Provit Farm Village',
                width: 680,
                height: 510,
            },
            {
                pill: 'MINI ZOO',
                title: 'Bertemu marmut lucu di area satwa.',
                desc: 'Ajak si kecil mengenal satwa lebih dekat dan menikmati momen memberi pakan bersama.',
                img: "{{ asset('images/feeding-marmut.jpg') }}",
                alt: 'Marmut sedang makan di area satwa Provit Farm Village',
                width: 1280,
                height: 960,
            },
            {
                pill: 'FEEDING IKAN',
                title: 'Serunya memberi makan ikan di kolam.',
                desc: 'Nikmati suasana teduh sambil berinteraksi langsung dengan ikan di area feeding.',
                img: "{{ asset('images/feeding-ikan.jpg') }}",
                alt: 'Kolam ikan dan area feeding ikan di Provit Farm Village',
                width: 1280,
                height: 960,
            },
        ];

        const carousel = document.getElementById('pfv-group-carousel');
        if (!carousel) return;

        const controls = carousel.parentElement;
        const dots = controls.querySelectorAll('.pfv-carousel-dot');
        const arrows = carousel.querySelectorAll('.pfv-carousel-arrow');
        const imageLayers = Array.from(carousel.querySelectorAll('.pfv-group-banner__img'));
        const imagePanel = carousel.querySelector('.pfv-group-banner__right');
        const pillEl = carousel.querySelector('.pfv-group-banner__pill');
        const titleEl = carousel.querySelector('.pfv-group-banner__title');
        const descEl = carousel.querySelector('.pfv-group-banner__desc');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        const preloadCache = new Map();
        const AUTOPLAY_DELAY = 5500;
        const COPY_FADE_DELAY = 200;
        const IMAGE_FADE_DURATION = 1000;
        let activeSlide = 0;
        let activeImage = imageLayers.find((image) => image.classList.contains('is-active'));
        let autoplayTimer;
        let transitionTimer;
        let copyTimer;
        let requestId = 0;
        let hovered = false;
        let touchStart = null;

        if (imageLayers.length !== 2 || !activeImage || !imagePanel) {
            console.error('Carousel Provit Farm Village membutuhkan dua lapisan gambar.');
            return;
        }

        function preloadImage(item) {
            if (preloadCache.has(item.img)) return preloadCache.get(item.img);

            const promise = new Promise((resolve, reject) => {
                const image = new Image();
                let settled = false;
                image.decoding = 'async';
                const finish = (error) => {
                    if (settled) return;
                    settled = true;
                    if (error) {
                        reject(error);
                    } else if (typeof image.decode === 'function') {
                        image.decode().then(() => resolve(image), reject);
                    } else {
                        resolve(image);
                    }
                };
                image.onload = () => finish();
                image.onerror = () => finish(new Error(`Gagal memuat foto carousel: ${item.img}`));
                image.src = item.img;

                if (image.complete) {
                    if (image.naturalWidth > 0) {
                        finish();
                    } else {
                        finish(new Error(`Gagal memuat foto carousel: ${item.img}`));
                    }
                }
            });

            preloadCache.set(item.img, promise);
            promise.then(undefined, () => preloadCache.delete(item.img));
            return promise;
        }

        function isAutoplayPaused() {
            return reducedMotion.matches || hovered || document.hidden || controls.contains(document.activeElement);
        }

        function scheduleAutoplay() {
            window.clearTimeout(autoplayTimer);
            if (isAutoplayPaused()) return;

            autoplayTimer = window.setTimeout(() => {
                showSlide((activeSlide + 1) % slides.length, true);
            }, AUTOPLAY_DELAY);
        }

        function showSlide(index, automatic = false) {
            const item = slides[index];
            if (!item) return;

            const currentRequest = ++requestId;
            window.clearTimeout(autoplayTimer);
            if (automatic && isAutoplayPaused()) return;
            if (index === activeSlide) {
                scheduleAutoplay();
                return;
            }

            preloadImage(item).then(() => {
                if (currentRequest !== requestId || (automatic && isAutoplayPaused())) return;

                const incomingImage = imageLayers.find((image) => image !== activeImage);
                const outgoingImage = activeImage;
                incomingImage.src = item.img;
                incomingImage.width = item.width;
                incomingImage.height = item.height;
                incomingImage.alt = item.alt;
                incomingImage.setAttribute('aria-hidden', 'false');
                outgoingImage.alt = '';
                outgoingImage.setAttribute('aria-hidden', 'true');

                carousel.classList.add('is-transitioning', 'is-copy-changing');
                incomingImage.classList.add('is-active');
                outgoingImage.classList.remove('is-active');
                activeImage = incomingImage;
                activeSlide = index;

                window.clearTimeout(transitionTimer);
                window.clearTimeout(copyTimer);
                if (pillEl) pillEl.textContent = item.pill;
                if (titleEl) titleEl.textContent = item.title;
                if (descEl) descEl.textContent = item.desc;
                dots.forEach((dot, dotIndex) => {
                    const isActive = dotIndex === index;
                    dot.classList.toggle('is-active', isActive);
                    dot.setAttribute('aria-pressed', String(isActive));
                });

                copyTimer = window.setTimeout(() => {
                    carousel.classList.remove('is-copy-changing');
                }, reducedMotion.matches ? 0 : COPY_FADE_DELAY);

                transitionTimer = window.setTimeout(() => {
                    carousel.classList.remove('is-transitioning');
                    scheduleAutoplay();
                }, reducedMotion.matches ? 0 : IMAGE_FADE_DURATION);

                preloadImage(slides[(index + 1) % slides.length]).catch((error) => {
                    console.error(error);
                });
            }).catch((error) => {
                if (currentRequest === requestId) {
                    console.error(error);
                    scheduleAutoplay();
                }
            });
        }

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                const idx = Number(dot.dataset.slide || 0);
                showSlide(idx);
            });
        });

        arrows.forEach((arrow) => {
            arrow.addEventListener('click', () => {
                const direction = arrow.dataset.direction;
                const step = direction === 'next' ? 1 : -1;
                showSlide((activeSlide + step + slides.length) % slides.length);
            });
        });

        controls.addEventListener('keydown', (event) => {
            if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;

            event.preventDefault();
            const step = event.key === 'ArrowRight' ? 1 : -1;
            showSlide((activeSlide + step + slides.length) % slides.length);
        });

        imagePanel.addEventListener('pointerdown', (event) => {
            if (event.pointerType === 'mouse' || event.target.closest('button')) return;
            touchStart = { x: event.clientX, y: event.clientY, id: event.pointerId };
            if (imagePanel.setPointerCapture) imagePanel.setPointerCapture(event.pointerId);
        });

        imagePanel.addEventListener('pointerup', (event) => {
            if (!touchStart || touchStart.id !== event.pointerId) return;

            const deltaX = event.clientX - touchStart.x;
            const deltaY = event.clientY - touchStart.y;
            touchStart = null;
            if (Math.abs(deltaX) < 48 || Math.abs(deltaX) <= Math.abs(deltaY)) return;

            const step = deltaX < 0 ? 1 : -1;
            showSlide((activeSlide + step + slides.length) % slides.length);
        });

        imagePanel.addEventListener('pointercancel', () => {
            touchStart = null;
        });

        controls.addEventListener('mouseenter', () => {
            hovered = true;
            window.clearTimeout(autoplayTimer);
        });

        controls.addEventListener('mouseleave', () => {
            hovered = false;
            scheduleAutoplay();
        });

        controls.addEventListener('focusin', () => {
            window.clearTimeout(autoplayTimer);
        });

        controls.addEventListener('focusout', (event) => {
            if (!controls.contains(event.relatedTarget)) scheduleAutoplay();
        });

        document.addEventListener('visibilitychange', scheduleAutoplay);
        if (reducedMotion.addEventListener) {
            reducedMotion.addEventListener('change', scheduleAutoplay);
        } else if (reducedMotion.addListener) {
            reducedMotion.addListener(scheduleAutoplay);
        }

        preloadImage(slides[1]).catch((error) => {
            console.error(error);
        });
        scheduleAutoplay();
    });
</script>
<script src="{{ asset('js/animasi.js') }}"></script>
</body>
</html>