<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pembayaran Tiket — Provit Farm Village</title>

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

    @php
        $paymentInfo = session('payment_info');
        if ($paymentInfo) {
            session()->forget('payment_info');
        }

        $order = $order ?? [
            'code' => 'PFV-260001',
            'status' => $paymentInfo ? 'Menunggu verifikasi' : 'Menunggu pembayaran',
            'visit_date' => 'Sabtu, 12 Des 2026',
            'items' => [
                [
                    'name' => 'Tiket Reguler (Sapera) — Weekday',
                    'qty' => 2,
                    'unit_price' => $defaultTicketPrice,
                    'subtotal' => $defaultTicketPrice * 2,
                ],
            ],
            'total_amount' => $defaultTicketPrice * 2,
            'back_url' => url('/#tiket'),
            'submit_url' => url('/tiket/pembayaran/konfirmasi'),
        ];

        if ($paymentInfo && isset($order)) {
            $order['status'] = 'Menunggu verifikasi';
        }

        $selectedMethod = old('payment_method', $paymentInfo['method'] ?? 'transfer_bank');

        $paymentInstructions = [
            'transfer_bank' => [
                'title' => 'Transfer Bank',
                'detail' => 'Bank BRI — 0091-01-002345-50-5 a.n. PT SNS 21 (Provit Farm Village)',
                'note' => 'Pastikan nominal transfer sesuai total bayar agar verifikasi lebih cepat.',
                'qr' => null,
            ],
            'qris' => [
                'title' => 'QRIS',
                'detail' => 'NMID: ID2025424448517 — PROVIT TIKET KEDAI',
                'note' => 'Scan kode QR melalui mobile banking atau e-wallet, lalu unggah bukti transaksi.',
                'qr' => asset('images/qris-provit.webp'),
            ],
            'e_wallet' => [
                'title' => 'E-Wallet (OVO / GoPay / DANA)',
                'detail' => 'Nomor Tujuan: 0812-3456-7890 a.n. Provit Farm Village',
                'note' => 'Cantumkan kode pesanan pada catatan pembayaran bila tersedia.',
                'qr' => null,
            ],
        ];

        // Ganti dengan nomor WhatsApp admin/ticketing Provit Farm Village (format 628...)
        $adminWaNumber = '6282223287473';
        $firstItem = $order['items'][0] ?? null;
        $itemSummary = $firstItem
            ? ($firstItem['name'] . ' x' . $firstItem['qty'])
            : 'Tiket Provit Farm Village';
        $formattedTotal = 'Rp' . number_format($order['total_amount'] ?? 0, 0, ',', '.');
        $activeMethodTitle = $paymentInstructions[$selectedMethod]['title'] ?? 'Transfer Bank';

        $waConfirmText = implode("\n", [
            "Halo Admin *Provit Farm Village*, saya ingin konfirmasi pembayaran tiket:",
            "- Kode Pesanan: *{$order['code']}*",
            "- Paket: {$itemSummary}",
            "- Tanggal Kunjungan: {$order['visit_date']}",
            "- Metode Bayar: {$activeMethodTitle}",
            "- Total Bayar: *{$formattedTotal}*",
            "Mohon konfirmasi status pesanan dan pengiriman e-tiketnya. Terima kasih!",
        ]);
        $waConfirmUrl = 'https://wa.me/' . $adminWaNumber . '?text=' . rawurlencode($waConfirmText);
    @endphp

    <main class="payment-page">
        <div class="payment-container">
            <header class="payment-header">
                <span class="payment-eyebrow">LANGKAH 3 DARI 4</span>
                <h1 class="payment-title">Pembayaran Tiket</h1>

                <div class="payment-steps" aria-label="Tahapan pemesanan tiket">
                    <span class="payment-step is-done">
                        <span class="payment-step__badge">&#10003;</span>
                        <span>Pilih tiket</span>
                    </span>
                    <span class="payment-step__arrow" aria-hidden="true">&rarr;</span>
                    <span class="payment-step is-done">
                        <span class="payment-step__badge">&#10003;</span>
                        <span>Data pengunjung</span>
                    </span>
                    <span class="payment-step__arrow" aria-hidden="true">&rarr;</span>
                    <span class="payment-step is-active">
                        <span class="payment-step__badge">3</span>
                        <span>Pembayaran</span>
                    </span>
                    <span class="payment-step__arrow" aria-hidden="true">&rarr;</span>
                    <span class="payment-step">
                        <span class="payment-step__badge">4</span>
                        <span>Selesai</span>
                    </span>
                </div>
            </header>

            @if ($errors->any())
                <div class="payment-alert payment-alert--error" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            @if ($paymentInfo)
                @php
                    $activeInst = $paymentInstructions[$paymentInfo['method']] ?? $paymentInstructions['transfer_bank'];
                @endphp
                <div class="payment-detail-banner" role="status">
                    <div class="payment-detail-banner__head">
                        <span class="payment-detail-banner__title">Status: Menunggu verifikasi</span>
                        <span class="payment-detail-banner__badge">{{ $activeInst['title'] }}</span>
                    </div>
                    <p class="payment-detail-banner__text">{{ $activeInst['detail'] }}</p>
                    <p class="payment-detail-banner__sub">{{ $activeInst['note'] }}</p>
                    @if (!empty($paymentInfo['open_wa']))
                        <script>
                            window.open(@json($waConfirmUrl), '_blank', 'noopener');
                        </script>
                    @endif
                    <div style="margin-top: 12px; display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                        <a
                            href="{{ $waConfirmUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn-confirm-payment"
                            style="text-decoration: none; background-color: #1f6f43;"
                        >
                            Konfirmasi via WhatsApp
                        </a>
                        <span class="payment-detail-banner__sub" style="margin: 0;">
                            Langsung kirim konfirmasi ke WA admin tanpa perlu login.
                        </span>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ $order['submit_url'] }}" enctype="multipart/form-data" class="payment-grid">
                @csrf
                <input type="hidden" name="order_code" value="{{ $order['code'] }}">

                <!-- Kolom Kiri: Metode Pembayaran & Unggah Bukti -->
                <div class="payment-left-stack">
                    <section class="payment-card" aria-label="Pilih metode pembayaran">
                        <h2 class="payment-card__title">Pilih metode pembayaran</h2>

                        <div class="payment-methods" role="radiogroup" aria-label="Metode pembayaran">
                            <label class="payment-method-item {{ $selectedMethod === 'transfer_bank' ? 'is-selected' : '' }}">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="transfer_bank"
                                    class="payment-method-radio"
                                    {{ $selectedMethod === 'transfer_bank' ? 'checked' : '' }}
                                >
                                <span class="payment-method-dot" aria-hidden="true"></span>
                                <span class="payment-method-content">
                                    <span class="payment-method-name">Transfer Bank</span>
                                    <span class="payment-method-desc">Unggah bukti transfer setelah membayar</span>
                                </span>
                            </label>

                            <label class="payment-method-item {{ $selectedMethod === 'qris' ? 'is-selected' : '' }}">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="qris"
                                    class="payment-method-radio"
                                    {{ $selectedMethod === 'qris' ? 'checked' : '' }}
                                >
                                <span class="payment-method-dot" aria-hidden="true"></span>
                                <span class="payment-method-content">
                                    <span class="payment-method-name">QRIS</span>
                                    <span class="payment-method-desc">Scan kode QR dari aplikasi bank / e-wallet</span>
                                </span>
                            </label>

                            <label class="payment-method-item {{ $selectedMethod === 'e_wallet' ? 'is-selected' : '' }}">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="e_wallet"
                                    class="payment-method-radio"
                                    {{ $selectedMethod === 'e_wallet' ? 'checked' : '' }}
                                >
                                <span class="payment-method-dot" aria-hidden="true"></span>
                                <span class="payment-method-content">
                                    <span class="payment-method-name">E-Wallet</span>
                                    <span class="payment-method-desc">OVO, GoPay, DANA, dan lainnya</span>
                                </span>
                            </label>
                        </div>

                        <p class="payment-method-note">
                            Rincian rekening / kode pembayaran tampil di bawah dan dipertegas setelah menekan &ldquo;Konfirmasi Pembayaran&rdquo;.
                        </p>

                        <div id="payment-method-preview" class="payment-method-details">
                            <strong>{{ $paymentInstructions[$selectedMethod]['title'] }}:</strong>
                            {{ $paymentInstructions[$selectedMethod]['detail'] }}

                            <div id="qris-preview-box" style="{{ $selectedMethod === 'qris' ? 'margin-top: 12px;' : 'display: none; margin-top: 12px;' }}">
                                <img
                                    src="{{ asset('images/qris-provit.webp') }}"
                                    alt="QRIS Provit Tiket Kedai (NMID ID2025424448517)"
                                    width="864"
                                    height="1152"
                                    style="display: block; max-width: 240px; width: 100%; height: auto; border-radius: 10px; border: 1px solid #e5dec9;"
                                >
                            </div>
                        </div>
                    </section>

                    <section class="payment-card" aria-label="Unggah bukti pembayaran">
                        <h2 class="payment-card__title">Unggah bukti pembayaran</h2>

                        <label for="payment-proof" class="payment-upload-box">
                            <span>&#8679; Pilih file bukti pembayaran</span>
                            <span id="payment-file-name" class="payment-upload-box__sub">JPG / PNG &middot; maks. 5 MB</span>
                            <img id="payment-proof-preview" class="payment-upload-box__preview" alt="Pratinjau bukti pembayaran">
                        </label>
                        <input
                            type="file"
                            id="payment-proof"
                            name="payment_proof"
                            accept="image/jpeg,image/png"
                            style="display: none;"
                            required
                        >

                        <div class="payment-actions">
                            <button type="submit" name="after_action" value="web" class="btn-confirm-payment">
                                Konfirmasi Pembayaran
                            </button>
                            <button type="submit" name="after_action" value="whatsapp" class="btn-back-outline">
                                Simpan &amp; Konfirmasi via WA
                            </button>
                            <a href="{{ $order['back_url'] }}" class="btn-back-outline">Kembali</a>
                        </div>
                    </section>
                </div>

                <!-- Kolom Kanan: Ringkasan Pesanan, Detail Harga & Status -->
                <aside class="payment-summary-card" aria-label="Ringkasan pesanan">
                    <span class="payment-summary__eyebrow">RINGKASAN PESANAN</span>
                    <div class="payment-summary__code">{{ $order['code'] }}</div>
                    <span class="payment-summary__status {{ $paymentInfo ? 'is-verifying' : '' }}">
                        {{ $order['status'] }}
                    </span>

                    <div class="payment-summary__rows">
                        <div class="payment-summary__row">
                            <span class="payment-summary__row-label">Status pesanan</span>
                            <span class="payment-summary__row-value">{{ $order['status'] }}</span>
                        </div>
                        <div class="payment-summary__row">
                            <span class="payment-summary__row-label">Tanggal kunjungan</span>
                            <span class="payment-summary__row-value">{{ $order['visit_date'] }}</span>
                        </div>

                        @foreach ($order['items'] as $line)
                            <div class="payment-summary__item">
                                <div class="payment-summary__row">
                                    <span class="payment-summary__row-label">{{ $line['name'] }} &times; {{ $line['qty'] }}</span>
                                    <span class="payment-summary__row-value">Rp{{ number_format($line['subtotal'], 0, ',', '.') }}</span>
                                </div>
                                <span class="payment-summary__unit-price">
                                    @ Rp{{ number_format($line['unit_price'], 0, ',', '.') }} / tiket
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <div class="payment-summary__total-row">
                        <span class="payment-summary__total-label">Total bayar</span>
                        <span class="payment-summary__total-amount">Rp{{ number_format($order['total_amount'], 0, ',', '.') }}</span>
                    </div>

                    <p class="payment-summary__footnote">
                        Setelah bukti diunggah, pembayaran diverifikasi oleh petugas ticketing via web admin dan konfirmasi dapat dikirim lewat WhatsApp tanpa login.
                    </p>
                </aside>
            </form>
        </div>
    </main>

    <script>
        (function () {
            const methodItems = document.querySelectorAll('.payment-method-item');
            const previewBox = document.getElementById('payment-method-preview');

            const methodTexts = {
                transfer_bank: '<strong>Transfer Bank:</strong> Bank BRI — 0091-01-002345-50-5 a.n. PT SNS 21 (Provit Farm Village).',
                qris: '<strong>QRIS:</strong> NMID: ID2025424448517 — Provit Farm Village (scan lewat mobile banking / e-wallet).',
                e_wallet: '<strong>E-Wallet:</strong> Nomor Tujuan: 0812-3456-7890 a.n. Provit Farm Village (OVO, GoPay, DANA).',
            };

            const qrisBox = document.getElementById('qris-preview-box');

            methodItems.forEach((item) => {
                const radio = item.querySelector('.payment-method-radio');
                radio.addEventListener('change', () => {
                    methodItems.forEach((el) => el.classList.remove('is-selected'));
                    if (radio.checked) {
                        item.classList.add('is-selected');
                        const detailHtml = methodTexts[radio.value] || methodTexts.transfer_bank;
                        if (qrisBox) {
                            qrisBox.style.display = radio.value === 'qris' ? 'block' : 'none';
                        }
                        previewBox.innerHTML = detailHtml + (qrisBox ? qrisBox.outerHTML : '');
                    }
                });
            });

            const proofInput = document.getElementById('payment-proof');
            const proofPreview = document.getElementById('payment-proof-preview');
            const fileNameText = document.getElementById('payment-file-name');

            proofInput.addEventListener('change', () => {
                const file = proofInput.files?.[0];
                if (!file) {
                    fileNameText.textContent = 'JPG / PNG · maks. 5 MB';
                    proofPreview.classList.remove('is-visible');
                    return;
                }

                fileNameText.textContent = file.name;
                const reader = new FileReader();
                reader.onload = (e) => {
                    proofPreview.src = e.target.result;
                    proofPreview.classList.add('is-visible');
                };
                reader.readAsDataURL(file);
            });
        })();
    </script>
    <script src="{{ asset('js/animasi.js') }}"></script>
</body>
</html>