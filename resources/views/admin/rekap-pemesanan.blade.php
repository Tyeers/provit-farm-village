<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin — Rekap Pemesanan | Provit Farm Village</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
    <style>
        .chart-bars.chart-bars--rekap {
            display: flex;
            flex-direction: row;
            align-items: flex-end;
            justify-content: flex-start;
            gap: 16px;
            width: 100%;
            height: 215px;
            padding: 12px 16px 24px;
            overflow-x: auto;
            overflow-y: hidden;
            user-select: none;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
        }

        /* Scrollbar tipis & rapi sesuai tema */
        .chart-bars.chart-bars--rekap::-webkit-scrollbar {
            height: 6px;
        }

        .chart-bars.chart-bars--rekap::-webkit-scrollbar-track {
            background: #F3EFE4;
            border-radius: 999px;
        }

        .chart-bars.chart-bars--rekap::-webkit-scrollbar-thumb {
            background: #C9C0AA;
            border-radius: 999px;
        }

        .chart-bars.chart-bars--rekap::-webkit-scrollbar-thumb:hover {
            background: #97A994;
        }

        .chart-bars--rekap .chart-bar-item {
            /* 1 layar pas menampilkan 7 hari (6 gap x 16px = 96px) */
            flex: 0 0 calc((100% - 96px) / 7);
            min-width: 72px;
            height: 100%;
            display: flex;
            flex-direction: column-reverse;
            align-items: center;
            justify-content: flex-start;
            gap: 10px;
        }

        .chart-bars--rekap .chart-bar-label {
            font-size: 12px;
            color: #6B7268;
            white-space: nowrap;
        }

        .chart-bars--rekap .chart-bar-track {
            flex: 1;
            width: 100%;
            height: 100%;
            background-color: transparent;
            display: flex;
            align-items: flex-end;
            justify-content: center;
        }

        .chart-bars--rekap .chart-bar-fill {
            width: 32px;
            max-width: 100%;
            min-height: 8px;
            background-color: #97A994; /* Hijau sage default */
            border-radius: 8px 8px 4px 4px;
            transition: height 0.3s ease, opacity 0.2s ease;
            cursor: pointer;
        }

        .chart-bars--rekap .chart-bar-fill:hover {
            opacity: 0.85;
        }

        .chart-bars--rekap .chart-bar-fill.is-peak {
            background-color: #C1653C; /* Oranye terakota untuk puncak */
        }

        .chart-bars--rekap .chart-bar-value {
            display: none;
        }

        /* Pop-up Detail Batang Grafik */
        .chart-popup-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(26, 48, 34, 0.35);
            z-index: 999;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .chart-popup-backdrop.is-open {
            display: flex;
        }

        .chart-popup-card {
            background: #FFFFFF;
            border: 1px solid #E5DEC9;
            border-radius: 16px;
            padding: 20px 24px;
            width: 100%;
            max-width: 340px;
            box-shadow: 0 12px 32px rgba(26, 48, 34, 0.14);
        }

        .chart-popup-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .chart-popup-title {
            margin: 0;
            font-size: 17px;
            font-weight: 600;
            color: #1A3022;
        }

        .chart-popup-close {
            background: none;
            border: none;
            font-size: 20px;
            color: #6B7268;
            cursor: pointer;
            line-height: 1;
            padding: 2px 6px;
        }

        .chart-popup-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 14px;
            color: #3F4A42;
            border-bottom: 1px solid #F3EFE4;
        }

        .chart-popup-row:last-child {
            border-bottom: none;
            font-weight: 600;
            color: #1A3022;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="admin-shell">
        @include('layouts.admin-sidebar')

        <main class="admin-main">
            <!-- Topbar -->
            <header class="admin-topbar">
                <div class="admin-topbar__left">
                    <button
                        id="admin-menu-btn"
                        type="button"
                        class="admin-menu-btn"
                        aria-label="Buka menu sidebar"
                        aria-expanded="false"
                    >
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div>
                        <h1 class="admin-page-title">Rekap Pemesanan</h1>
                        <p class="admin-page-subtitle">Laporan pemesanan untuk evaluasi dan pelaporan</p>
                    </div>
                </div>

                <div class="admin-topbar__actions">
                    <label class="admin-search" for="rekap-search">
                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="M21 21l-4.35-4.35" />
                        </svg>
                        <input id="rekap-search" type="search" class="admin-search__input" placeholder="Cari..." />
                    </label>

                    <button type="button" class="admin-notif-btn" aria-label="Notifikasi">
                        <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0h6z" />
                        </svg>
                    </button>
                </div>
            </header>

            <!-- Toolbar Rentang Waktu & Unduh PDF / Excel -->
            <div class="report-toolbar">
                <div class="filter-tabs" role="tablist" aria-label="Filter rentang waktu laporan">
                    <a
                        href="{{ route('admin.rekap.index', ['range' => '7d']) }}"
                        class="filter-tab {{ $range === '7d' ? 'filter-tab--active' : '' }}"
                    >
                        7 hari
                    </a>
                    <a
                        href="{{ route('admin.rekap.index', ['range' => '30d']) }}"
                        class="filter-tab {{ $range === '30d' ? 'filter-tab--active' : '' }}"
                    >
                        30 hari
                    </a>
                    <a
                        href="{{ route('admin.rekap.index', ['range' => 'month']) }}"
                        class="filter-tab {{ $range === 'month' ? 'filter-tab--active' : '' }}"
                    >
                        Bulan ini
                    </a>
                    <button
                        type="button"
                        id="btn-custom-range"
                        class="filter-tab {{ $range === 'custom' ? 'filter-tab--active' : '' }}"
                    >
                        Kustom
                    </button>
                </div>

                <div class="report-toolbar__actions">
                    <button type="button" id="btn-export-pdf" class="btn-outline-pill">Unduh PDF</button>
                    <a href="{{ route('admin.rekap.export-excel', request()->only(['range', 'start_date', 'end_date'])) }}" class="btn-solid-forest">Unduh Excel</a>
                </div>
            </div>

            <!-- Bar Rentang Tanggal Kustom -->
            <form method="GET" action="{{ route('admin.rekap.index') }}" id="custom-range-bar" class="custom-range-bar {{ $range === 'custom' ? 'is-open' : '' }}">
                <input type="hidden" name="range" value="custom" />
                <span class="custom-range-bar__label">Dari</span>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="custom-range-bar__input" />
                <span class="custom-range-bar__label">Sampai</span>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="custom-range-bar__input" />
                <button type="submit" class="btn-solid-forest">Terapkan</button>
            </form>

            <!-- 4 KPI Cards -->
            <section class="kpi-grid" aria-label="Ringkasan Rekap Pemesanan">
                <article class="kpi-card">
                    <p class="kpi-card__label">Total pemesanan</p>
                    <p class="kpi-card__value">{{ $kpis['total_orders'] }}</p>
                    <p class="kpi-card__meta">{{ $kpis['total_orders_meta'] }}</p>
                </article>

                <article class="kpi-card">
                    <p class="kpi-card__label">Tiket terjual</p>
                    <p class="kpi-card__value">{{ $kpis['tickets_sold'] }}</p>
                    <p class="kpi-card__meta">{{ $kpis['tickets_sold_meta'] }}</p>
                </article>

                <article class="kpi-card">
                    <p class="kpi-card__label">Reservasi rombongan</p>
                    <p class="kpi-card__value">{{ $kpis['group_reservations'] }}</p>
                    <p class="kpi-card__meta">{{ $kpis['group_reservations_meta'] }}</p>
                </article>

                <article class="kpi-card">
                    <p class="kpi-card__label">Pembayaran terverifikasi</p>
                    <p class="kpi-card__value">{{ $kpis['verified_rate'] }}</p>
                    <p class="kpi-card__meta">{{ $kpis['verified_rate_meta'] }}</p>
                </article>
            </section>

            <!-- Grafik Pemesanan per Hari -->
            <section class="panel-card chart-card" aria-label="Grafik Pemesanan per Hari">
                <h2 class="panel-card__title">Pemesanan per hari</h2>

                @php
                    $maxPercent = collect($chartItems)->max('percent') ?? 0;
                    $rekapByLabel = collect($rekapRows)->keyBy(function ($row) {
                        return \Carbon\Carbon::parse($row['date'])->format('d M');
                    });
                @endphp

                <div class="chart-bars chart-bars--rekap">
                    @foreach ($chartItems as $bar)
                        @php
                            $val = (int) $bar['value'];
                            $isPeak = $val > 0 && ($bar['percent'] ?? 0) >= $maxPercent;
                            $detail = $rekapByLabel->get($bar['label']);
                        @endphp
                        <div class="chart-bar-item">
                            <span class="chart-bar-label">{{ $bar['label'] }}</span>
                            <div class="chart-bar-track">
                                <div
                                    class="chart-bar-fill {{ $isPeak ? 'is-peak' : '' }}"
                                    style="height: {{ $val > 0 ? $bar['percent'] : 0 }}%;"
                                    title="{{ $bar['label'] }}: {{ $bar['value'] }}"
                                    data-date="{{ $detail['date'] ?? $bar['label'] }}"
                                    data-total="{{ $detail['total_tickets'] ?? $bar['value'] }}"
                                    data-individu="{{ $detail['individual_tickets'] ?? '0 tiket' }}"
                                    data-rombongan="{{ $detail['group_info'] ?? '0 rombongan' }}"
                                ></div>
                            </div>
                            <span class="chart-bar-value">{{ $bar['value'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- Tabel Rekap per Hari -->
            <section class="panel-card" aria-label="Tabel Rekap per Hari">
                <h2 class="panel-card__title">Rekap per hari</h2>

                <div class="table-wrap">
                    <table class="orders-table" id="rekap-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Tiket Individu</th>
                                <th>Rombongan</th>
                                <th>Total Tiket</th>
                                <th>Status Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rekapRows as $row)
                                <tr>
                                    <td>{{ $row['date'] }}</td>
                                    <td>{{ $row['individual_tickets'] }}</td>
                                    <td>{{ $row['group_info'] }}</td>
                                    <td>{{ $row['total_tickets'] }}</td>
                                    <td>
                                        <span class="status-badge {{ $row['badge_class'] }}">
                                            {{ $row['payment_status'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <!-- Pop-up Detail Batang Grafik -->
    <div id="chart-popup" class="chart-popup-backdrop" role="dialog" aria-modal="true" aria-labelledby="popup-date">
        <div class="chart-popup-card">
            <div class="chart-popup-header">
                <h3 id="popup-date" class="chart-popup-title">Detail Pemesanan</h3>
                <button type="button" id="popup-close" class="chart-popup-close" aria-label="Tutup">&times;</button>
            </div>
            <div class="chart-popup-row">
                <span>Perorangan (Individu)</span>
                <strong id="popup-individu">0 tiket</strong>
            </div>
            <div class="chart-popup-row">
                <span>Rombongan</span>
                <strong id="popup-rombongan">0 rombongan</strong>
            </div>
            <div class="chart-popup-row">
                <span>Total Tiket Terjual</span>
                <strong id="popup-total">0 tiket</strong>
            </div>
        </div>
    </div>

    <script>
        const sidebarBtn = document.getElementById('admin-menu-btn');
        const sidebar = document.getElementById('admin-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');

        function toggleSidebar(forceState) {
            const shouldOpen = typeof forceState === 'boolean'
                ? forceState
                : !sidebar.classList.contains('is-open');

            sidebar.classList.toggle('is-open', shouldOpen);
            backdrop.classList.toggle('is-open', shouldOpen);
            sidebarBtn.setAttribute('aria-expanded', String(shouldOpen));
        }

        if (sidebarBtn && sidebar && backdrop) {
            sidebarBtn.addEventListener('click', () => toggleSidebar());
            backdrop.addEventListener('click', () => toggleSidebar(false));
        }

        const btnCustomRange = document.getElementById('btn-custom-range');
        const customRangeBar = document.getElementById('custom-range-bar');

        if (btnCustomRange && customRangeBar) {
            btnCustomRange.addEventListener('click', () => {
                customRangeBar.classList.toggle('is-open');
            });
        }

        const btnExportPdf = document.getElementById('btn-export-pdf');
        if (btnExportPdf) {
            btnExportPdf.addEventListener('click', () => window.print());
        }

        const searchInput = document.getElementById('rekap-search');
        const tableRows = document.querySelectorAll('#rekap-table tbody tr');

        if (searchInput) {
            searchInput.addEventListener('input', () => {
                const query = searchInput.value.trim().toLowerCase();
                tableRows.forEach((row) => {
                    row.style.display = !query || row.textContent.toLowerCase().includes(query) ? '' : 'none';
                });
            });
        }

        // Drag-to-scroll pada grafik Pemesanan per hari
        const chartScroll = document.querySelector('.chart-bars--rekap');
        if (chartScroll) {
            let isDown = false;
            let startX;
            let scrollLeft;

            chartScroll.addEventListener('mousedown', (e) => {
                isDown = true;
                chartScroll.style.scrollBehavior = 'auto';
                startX = e.pageX - chartScroll.offsetLeft;
                scrollLeft = chartScroll.scrollLeft;
            });

            chartScroll.addEventListener('mouseleave', () => {
                isDown = false;
                chartScroll.style.scrollBehavior = 'smooth';
            });

            chartScroll.addEventListener('mouseup', () => {
                isDown = false;
                chartScroll.style.scrollBehavior = 'smooth';
            });

            chartScroll.addEventListener('mousemove', (e) => {
                if (!isDown) return;
                e.preventDefault();
                const x = e.pageX - chartScroll.offsetLeft;
                const walk = (x - startX) * 1.5;
                chartScroll.scrollLeft = scrollLeft - walk;
            });
        }

        // Pop-up detail saat batang grafik diklik
        const popup = document.getElementById('chart-popup');
        const popupClose = document.getElementById('popup-close');
        const popupDate = document.getElementById('popup-date');
        const popupIndividu = document.getElementById('popup-individu');
        const popupRombongan = document.getElementById('popup-rombongan');
        const popupTotal = document.getElementById('popup-total');

        document.querySelectorAll('.chart-bars--rekap .chart-bar-fill').forEach((bar) => {
            bar.addEventListener('click', (e) => {
                e.stopPropagation();
                popupDate.textContent = bar.dataset.date || 'Detail Pemesanan';
                popupIndividu.textContent = bar.dataset.individu || '0 tiket';
                popupRombongan.textContent = bar.dataset.rombongan || '0 rombongan';
                popupTotal.textContent = bar.dataset.total || '0 tiket';
                popup.classList.add('is-open');
            });
        });

        function closePopup() {
            popup.classList.remove('is-open');
        }

        if (popupClose) popupClose.addEventListener('click', closePopup);
        if (popup) {
            popup.addEventListener('click', (e) => {
                if (e.target === popup) closePopup();
            });
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closePopup();
        });
    </script>
</body>
</html>