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
            flex-direction: column;
            gap: 10px;
            width: 100%;
            max-height: 260px;
            padding: 8px 6px 8px 0;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .chart-bars--rekap .chart-bar-item {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 12px;
            width: 100%;
        }

        .chart-bars--rekap .chart-bar-label {
            flex: 0 0 56px;
            font-size: 12px;
            color: #4b5563;
            white-space: nowrap;
        }

        .chart-bars--rekap .chart-bar-track {
            flex: 1;
            height: 14px;
            background-color: #f3efe6;
            border-radius: 999px;
            overflow: hidden;
        }

        .chart-bars--rekap .chart-bar {
            height: 100%;
            background-color: #2f5233;
            border-radius: 999px;
            transition: width 0.25s ease, background-color 0.2s ease;
        }

        .chart-bars--rekap .chart-bar--accent {
            background-color: #c86d3b;
        }

        .chart-bars--rekap .chart-bar-value {
            flex: 0 0 64px;
            font-size: 12px;
            color: #6b7280;
            text-align: right;
            white-space: nowrap;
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

                <div class="chart-bars chart-bars--rekap">
                    @foreach ($chartItems as $bar)
                        <div class="chart-bar-item">
                            <span class="chart-bar-label">{{ $bar['label'] }}</span>
                            <div class="chart-bar-track">
                                <div
                                    class="chart-bar {{ $bar['accent'] ? 'chart-bar--accent' : '' }}"
                                    style="width: {{ $bar['percent'] }}%;"
                                    title="{{ $bar['label'] }}: {{ $bar['value'] }}"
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
    </script>
</body>
</html>