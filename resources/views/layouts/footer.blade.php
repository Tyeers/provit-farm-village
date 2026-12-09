<link rel="stylesheet" href="{{ asset('css/footer.css') }}" />

<footer class="site-footer">
    <div class="site-footer__container">
        <div class="site-footer__grid">
            <!-- Brand & Deskripsi -->
            <div class="site-footer__brand">
                <p class="site-footer__brand-title">Provit Farm Village</p>
                <p class="site-footer__brand-desc">
                    Agrowisata terpadu di Sumbang, Banyumas &mdash; susu kambing segar, edukasi peternakan, dan rekreasi ramah keluarga.
                </p>
            </div>

            <!-- Kolom Menu -->
            <div>
                <h2 class="site-footer__heading">Menu</h2>
                <ul class="site-footer__list">
                    <li><a href="{{ url('/') }}" class="site-footer__link">Beranda</a></li>
                    <li><a href="{{ url('/#wahana') }}" class="site-footer__link">Wahana</a></li>
                    <li><a href="{{ url('/#tiket') }}" class="site-footer__link">Tiket</a></li>
                    <li><a href="{{ url('/#reservasi') }}" class="site-footer__link">Reservasi</a></li>
                    <li><a href="{{ url('/#souvenir') }}" class="site-footer__link">Souvenir</a></li>
                    <li><a href="{{ url('/#kritik-saran') }}" class="site-footer__link">Kritik &amp; Saran</a></li>
                </ul>
            </div>

            <!-- Kolom Kontak -->
            <div>
                <h2 class="site-footer__heading">Kontak</h2>
                <ul class="site-footer__list">
                    <li>
                        <a href="https://wa.me/6285189992121" class="site-footer__link">+62 851-8999-2121</a>
                    </li>
                    <li><span class="site-footer__text">Ciberem, Sumbang</span></li>
                    <li><span class="site-footer__text">Banyumas, Jawa Tengah</span></li>
                </ul>
            </div>

            <!-- Kolom Ikuti Kami -->
            <div>
                <h2 class="site-footer__heading">Ikuti Kami</h2>
                <ul class="site-footer__list">
                    <li>
                        <a href="https://www.instagram.com/provitland/" target="_blank" rel="noopener noreferrer" class="site-footer__link">
                            Instagram
                        </a>
                    </li>
                    <li>
                        <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" class="site-footer__link">
                            TikTok
                        </a>
                    </li>
                    <li>
                        <a href="https://wa.me/6285189992121" target="_blank" rel="noopener noreferrer" class="site-footer__link">
                            WhatsApp
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <hr class="site-footer__divider" />

        <div class="site-footer__bottom">
            <p class="site-footer__copyright">&copy; {{ date('Y') }} Provit Farm Village. All rights reserved.</p>
        </div>
    </div>
</footer>