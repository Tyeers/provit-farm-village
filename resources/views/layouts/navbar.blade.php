<!DOCTYPE html>
<html lang="id">
    @php
        $homeAnchor = request()->routeIs('home') ? '#' : route('home') . '#';
    $isPromoPage = request()->routeIs('promo');
    @endphp
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Provit Farm Village — Agrowisata &amp; Eduwisata</title>
        <link rel="stylesheet" href="{{ asset('css/navbar.css') }}" />
    </head>
    <body>
        <header class="site-header">
        <!-- Top Announcement Bar -->
        <div class="announcement-bar">
            <div class="announcement-bar__inner">
            <span>Promo Liburan Akhir Tahun · Tiket grup sekolah &amp; komunitas dapat harga spesial</span>
            <a href="https://wa.me/6285189992121?text=Halo%20Provit%20Farm%20Village%2C%20saya%20ingin%20bertanya%20tentang%20promo." class="announcement-bar__link" target="_blank" rel="noopener noreferrer" aria-label="Hubungi Provit Farm Village tentang promo melalui WhatsApp">
                <span>Lihat promo</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
            </div>
        </div>

        <!-- Main Navbar -->
        <nav class="navbar" aria-label="Navigasi Utama">
            <div class="navbar__container">
            <!-- Brand Logo -->
                <a href="{{ url('/') }}" class="navbar__brand">
                    <img
                        src="{{ asset('/images/provit-farm-village-logo.png') }}"
                        alt="Provit Farm Village"
                        class="navbar__logo-img"
                    />
                </a>

            <!-- Desktop Links -->
            <ul class="navbar__menu">
                <li><a href="{{ $homeAnchor }}beranda" class="navbar__link {{ request()->routeIs('home') ? 'navbar__link--active' : '' }}">Beranda</a></li>
                <li><a href="{{ $homeAnchor }}tentang-kami" class="navbar__link">Tentang</a></li>
                <li><a href="{{ $homeAnchor }}wahana" class="navbar__link">Wahana</a></li>
                <li><a href="{{ $homeAnchor }}tiket" class="navbar__link">Tiket</a></li>
                <li><a href="{{ route('promo') }}" class="navbar__link {{ $isPromoPage ? 'navbar__link--active' : '' }}" @if ($isPromoPage) aria-current="page" @endif>Promo</a></li>
                <li><a href="{{ $homeAnchor }}lokasi" class="navbar__link">Lokasi</a></li>
            </ul>

            <!-- CTA & Mobile Toggle -->
            <div class="navbar__actions">
                <a href="{{ $homeAnchor }}tiket" class="btn-pill-primary">Beli Tiket</a>

                <button
                id="mobile-menu-btn"
                class="navbar__toggle"
                type="button"
                aria-controls="mobile-menu"
                aria-expanded="false"
                aria-label="Buka menu navigasi"
                >
                <svg id="icon-open" class="navbar__toggle-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg id="icon-close" class="navbar__toggle-icon is-hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                </button>
            </div>
            </div>

            <!-- Mobile Drawer -->
            <div id="mobile-menu" class="navbar__drawer">
            <ul class="navbar__drawer-list">
                <li><a href="{{ $homeAnchor }}beranda" class="navbar__drawer-link {{ request()->routeIs('home') ? 'navbar__drawer-link--active' : '' }}">Beranda</a></li>
                <li><a href="{{ $homeAnchor }}tentang-kami" class="navbar__drawer-link">Tentang</a></li>
                <li><a href="{{ $homeAnchor }}wahana" class="navbar__drawer-link">Wahana</a></li>
                <li><a href="{{ $homeAnchor }}tiket" class="navbar__drawer-link">Tiket</a></li>
                <li><a href="{{ route('promo') }}" class="navbar__drawer-link {{ $isPromoPage ? 'navbar__drawer-link--active' : '' }}" @if ($isPromoPage) aria-current="page" @endif>Promo</a></li>
                <li><a href="{{ $homeAnchor }}lokasi" class="navbar__drawer-link">Lokasi</a></li>
            </ul>
            </div>
        </nav>
        </header>

        <script>
        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const iconOpen = document.getElementById('icon-open');
        const iconClose = document.getElementById('icon-close');

        menuBtn.addEventListener('click', () => {
            const isExpanded = menuBtn.getAttribute('aria-expanded') === 'true';
            menuBtn.setAttribute('aria-expanded', String(!isExpanded));
            mobileMenu.classList.toggle('is-open');
            iconOpen.classList.toggle('is-hidden');
            iconClose.classList.toggle('is-hidden');
        });
        </script>
    </body>
</html>
