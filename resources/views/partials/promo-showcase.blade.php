@php
    $promoWhatsApp = 'https://wa.me/6285189992121?text=' . rawurlencode('Halo Provit Farm Village, saya ingin bertanya tentang promo kunjungan.');
    $adminPromotions = ($promoSlides ?? collect())->filter(fn ($item) => !empty($item->banner_path))->values();
@endphp

<section class="promo-showcase" aria-labelledby="promo-heading">
    <div class="promo-showcase__copy">
        <span class="promo-showcase__eyebrow">PROMO SPESIAL</span>
        <h1 id="promo-heading">Liburan seru, lebih hemat bersama keluarga.</h1>
        <p>
            Lihat penawaran kunjungan terbaru Provit Farm Village. Pilih poster promo,
            lalu hubungi kami untuk informasi dan reservasi.
        </p>
        <a class="promo-showcase__cta" href="{{ $promoWhatsApp }}" target="_blank" rel="noopener noreferrer">
            <svg aria-hidden="true" viewBox="0 0 24 24">
                <path d="M20.5 11.8a8.6 8.6 0 0 1-12.7 7.5L3 20.5l1.2-4.6a8.6 8.6 0 1 1 16.3-4.1Z"></path>
                <path d="M8.2 7.8c.2-.4.4-.4.7-.4h.5c.2 0 .4.1.5.4l.7 1.7c.1.2.1.4 0 .6l-.5.7c-.2.2-.2.4 0 .6.4.7 1.1 1.4 1.8 1.8.2.1.4.1.6-.1l.7-.8c.2-.2.4-.2.6-.1l1.6.8c.3.1.4.3.4.5 0 .3-.2 1.1-.7 1.5-.5.5-1.1.7-1.8.6-1.1-.2-2.4-.8-3.7-2-1.1-1.1-1.8-2.4-2-3.5-.1-.7.1-1.4.6-1.9.2-.2.4-.4.7-.4Z"></path>
            </svg>
            Tanya promo via WhatsApp
        </a>
        <p class="promo-showcase__note">Tekan poster atau tombol untuk chat langsung dengan tim kami.</p>
    </div>

    <section
        class="promo-carousel"
        data-promo-carousel
        role="region"
        aria-roledescription="carousel"
        aria-label="Poster promo Provit Farm Village"
    >
        <div class="promo-carousel__viewport">
            <div class="promo-carousel__track" data-promo-track>
                @if ($adminPromotions->isNotEmpty())
                    @foreach ($adminPromotions as $index => $promo)
                        @php
                            $waItemUrl = 'https://wa.me/6285189992121?text=' . rawurlencode("Halo Provit Farm Village, saya ingin bertanya tentang promo: {$promo->title}.");
                        @endphp
                        <a
                            class="promo-slide"
                            href="{{ $waItemUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Tanya promo {{ $promo->title }} melalui WhatsApp"
                            aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                            tabindex="{{ $index === 0 ? '0' : '-1' }}"
                        >
                            <img
                                src="{{ asset('storage/' . $promo->banner_path) }}"
                                alt="{{ $promo->title }}"
                                width="1344"
                                height="768"
                                @if ($index === 0) fetchpriority="high" @else loading="lazy" @endif
                            >
                        </a>
                    @endforeach
                @else
                    <a
                        class="promo-slide"
                        href="{{ $promoWhatsApp }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Tanya promo diskon tiket 50 persen melalui WhatsApp"
                        aria-hidden="false"
                        tabindex="0"
                    >
                        <img
                            src="{{ asset('images/promo-special-50.png') }}"
                            alt="Promo spesial diskon tiket masuk 50 persen untuk kunjungan keluarga dan pelajar"
                            width="1344"
                            height="768"
                            fetchpriority="high"
                        >
                    </a>
                    <a
                        class="promo-slide"
                        href="{{ $promoWhatsApp }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Tanya promo diskon kunjungan melalui WhatsApp"
                        aria-hidden="true"
                        tabindex="-1"
                    >
                        <img
                            src="{{ asset('images/promo-diskon-kunjungan.png') }}"
                            alt="Promo diskon kunjungan Provit Farm Village dengan bonus susu kambing segar"
                            width="1344"
                            height="768"
                            loading="lazy"
                        >
                    </a>
                @endif
            </div>

            <button class="promo-carousel__arrow promo-carousel__arrow--previous" type="button" data-promo-previous aria-label="Lihat promo sebelumnya">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m14 18-6-6 6-6"></path></svg>
            </button>
            <button class="promo-carousel__arrow promo-carousel__arrow--next" type="button" data-promo-next aria-label="Lihat promo berikutnya">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m10 18 6-6-6-6"></path></svg>
            </button>
        </div>

        @php
            $totalSlides = $adminPromotions->isNotEmpty() ? $adminPromotions->count() : 2;
        @endphp
        <div class="promo-carousel__dots" aria-label="Pilih poster promo">
            @for ($i = 0; $i < $totalSlides; $i++)
                <button
                    class="promo-carousel__dot {{ $i === 0 ? 'is-active' : '' }}"
                    type="button"
                    data-promo-index="{{ $i }}"
                    aria-label="Poster promo {{ $i + 1 }}"
                    aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                ></button>
            @endfor
        </div>
    </section>
</section>