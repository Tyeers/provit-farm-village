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
                'weekday_price' => 20000,
                'weekend_price' => 25000,
                'benefits' => 'Kolam renang · Edukasi pemerahan susu kambing · Animal Show',
            ],
            [
                'key' => 'anglo',
                'name' => 'Tiket Paket Anglo',
                'tag' => 'Paket Terusan',
                'weekday_price' => 30000,
                'weekend_price' => 35000,
                'benefits' => 'Kolam renang · Edukasi pemerahan susu kambing · Animal Show · Animal feeding (1 pcs pakan ikan/kambing/burung) · 1 pcs dot susu anak kambing',
            ],
            [
                'key' => 'merino',
                'name' => 'Tiket Paket Merino',
                'tag' => 'Paket Terusan',
                'weekday_price' => 45000,
                'weekend_price' => 50000,
                'benefits' => 'Kolam renang · Edukasi pemerahan susu kambing · Animal Show · Animal feeding (3 pcs pakan ikan/kambing/burung) · 1 pcs dot susu anak kambing · Free PYGMY Playground',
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
                            <span id="price-weekday-display" class="day-type-card__price">Rp20.000</span>
                            <span class="day-type-card__unit">per orang</span>
                        </button>

                        <button type="button" id="btn-day-weekend" class="day-type-card" data-day="weekend">
                            <span class="day-type-card__label">Weekend &amp; Public Holiday</span>
                            <span id="price-weekend-display" class="day-type-card__price">Rp25.000</span>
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
                <form id="group-reservation-form" class="ticket-card-dark" method="POST" action="{{ url('/reservasi-rombongan') }}">
                    @csrf

                    <div class="ticket-card__top">
                        <div>
                            <h3 class="ticket-card__heading">Reservasi Rombongan</h3>
                            <p class="ticket-card__subheading">Sekolah, komunitas, dan keluarga besar</p>
                        </div>
                        <span class="ticket-pill-badge ticket-pill-badge--terracotta">HARGA SPESIAL</span>
                    </div>

                    <input type="hidden" id="group-category" name="group_type" value="Sekolah">
                    <div class="group-type-pills" role="group" aria-label="Jenis rombongan">
                        <button type="button" class="group-type-pill is-active" data-group="Sekolah">Sekolah</button>
                        <button type="button" class="group-type-pill" data-group="Komunitas">Komunitas</button>
                        <button type="button" class="group-type-pill" data-group="Keluarga besar">Keluarga besar</button>
                    </div>

                    <div class="ticket-form-group">
                        <label for="group-institution" class="ticket-field-label">Nama instansi / komunitas</label>
                        <input
                            type="text"
                            id="group-institution"
                            name="institution_name"
                            class="ticket-input"
                            placeholder="Contoh: SD Negeri 1 Purwokerto"
                            required
                        >
                    </div>

                    <div class="ticket-row-2col">
                        <div class="ticket-form-group">
                            <label for="group-date" class="ticket-field-label">Tanggal kunjungan</label>
                            <input type="date" id="group-date" name="visit_date" class="ticket-input" required>
                        </div>

                        <div class="ticket-form-group">
                            <label for="group-participants" class="ticket-field-label">Jumlah peserta</label>
                            <input
                                type="number"
                                id="group-participants"
                                name="participants"
                                min="10"
                                class="ticket-input"
                                placeholder="Contoh: 40"
                                required
                            >
                        </div>
                    </div>

                    <div class="ticket-form-group">
                        <label for="group-whatsapp" class="ticket-field-label">No. WhatsApp penanggung jawab</label>
                        <input
                            type="tel"
                            id="group-whatsapp"
                            name="whatsapp"
                            class="ticket-input"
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

            let currentWeekdayPrice = 20000;
            let currentWeekendPrice = 25000;
            let currentDay = 'weekday';

            function formatRupiah(amount) {
                return 'Rp' + Number(amount).toLocaleString('id-ID');
            }

            function updateTotal() {
                const qty = Math.max(1, parseInt(ticketQtyInput.value, 10) || 1);
                const unitPrice = currentDay === 'weekend' ? currentWeekendPrice : currentWeekdayPrice;
                ticketQtyDisplay.textContent = qty;
                ticketTotalDisplay.textContent = formatRupiah(unitPrice * qty);
            }

            packageButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    packageButtons.forEach((b) => b.classList.remove('is-selected'));
                    btn.classList.add('is-selected');

                    currentWeekdayPrice = parseInt(btn.dataset.weekday, 10);
                    currentWeekendPrice = parseInt(btn.dataset.weekend, 10);
                    selectedPackageInput.value = btn.dataset.packageName;

                    priceWeekdayDisplay.textContent = formatRupiah(currentWeekdayPrice);
                    priceWeekendDisplay.textContent = formatRupiah(currentWeekendPrice);

                    updateTotal();
                });
            });

            dayButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    dayButtons.forEach((b) => b.classList.remove('is-active'));
                    btn.classList.add('is-active');

                    currentDay = btn.dataset.day;
                    selectedDayInput.value = currentDay;
                    updateTotal();
                });
            });

            document.querySelectorAll('.counter-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const delta = parseInt(btn.dataset.delta, 10) || 0;
                    const nextVal = Math.max(1, (parseInt(ticketQtyInput.value, 10) || 1) + delta);
                    ticketQtyInput.value = nextVal;
                    updateTotal();
                });
            });

            const groupPills = document.querySelectorAll('.group-type-pill');
            const groupCategoryInput = document.getElementById('group-category');

            groupPills.forEach((pill) => {
                pill.addEventListener('click', () => {
                    groupPills.forEach((p) => p.classList.remove('is-active'));
                    pill.classList.add('is-active');
                    groupCategoryInput.value = pill.dataset.group;
                });
            });

            updateTotal();
        })();
    </script>
</body>
</html>