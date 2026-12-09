<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin — Dashboard | Provit Farm Village</title>
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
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
                        <h1 class="admin-page-title">Dashboard</h1>
                        <p class="admin-page-subtitle">Ringkasan aktivitas Provit Farm Village hari ini ({{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY') }})</p>
                    </div>
                </div>

                <div class="admin-topbar__actions">
                    <label class="admin-search" for="dashboard-search">
                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="M21 21l-4.35-4.35" />
                        </svg>
                        <input id="dashboard-search" type="search" class="admin-search__input" placeholder="Cari pesanan..." />
                    </label>

                    <a href="{{ url('/admin/pemesanan-tiket') }}" class="admin-notif-btn" aria-label="Notifikasi verifikasi pembayaran">
                        <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0h6z" />
                        </svg>
                    </a>
                </div>
            </header>

            <!-- 4 KPI Cards -->
            <section class="kpi-grid" aria-label="Ringkasan Statistik">
                <article class="kpi-card">
                    <p class="kpi-card__label">Pesanan hari ini</p>
                    <p class="kpi-card__value">{{ $ordersToday }}</p>
                    <p class="kpi-card__meta">{{ $ordersDiffText }}</p>
                </article>

                <article class="kpi-card">
                    <p class="kpi-card__label">Menunggu verifikasi</p>
                    <p class="kpi-card__value">{{ $pendingOrdersCount }}</p>
                    <p class="kpi-card__meta">Perlu tindakan</p>
                </article>

                <article class="kpi-card">
                    <p class="kpi-card__label">Reservasi rombongan baru</p>
                    <p class="kpi-card__value">{{ $newReservationsCount }}</p>
                    <p class="kpi-card__meta">Menunggu konfirmasi</p>
                </article>

                <article class="kpi-card">
                    <p class="kpi-card__label">Kritik &amp; saran baru</p>
                    <p class="kpi-card__value">{{ $unhandledFeedbackCount }}</p>
                    <p class="kpi-card__meta">Belum ditanggapi</p>
                </article>
            </section>

            <!-- Chart & Perlu Tindakan -->
            <section class="dashboard-mid-grid">
                <article class="panel-card">
                    <h2 class="panel-card__title">Pemesanan 7 hari terakhir</h2>

                    <div class="bar-chart" role="img" aria-label="Grafik pemesanan 7 hari terakhir">
                        @foreach ($chartDays as $day)
                            @php
                                $scaledVal = $maxChartCount > 0 ? round(($day['count'] / $maxChartCount) * 100) : 0;
                                $isPeak = $day['count'] > 0 && $day['count'] === $maxChartCount;
                            @endphp
                            <div class="bar-chart__col">
                                <div
                                    class="bar-chart__bar {{ $isPeak ? 'bar-chart__bar--peak' : '' }}"
                                    style="--val: {{ $scaledVal }};"
                                    title="{{ $day['label'] }} ({{ $day['date_label'] }}): {{ $day['count'] }} pesanan"
                                ></div>
                                <span class="bar-chart__label">{{ $day['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </article>

                <article class="panel-card">
                    <h2 class="panel-card__title">Perlu tindakan</h2>

                    <div class="action-list">
                        <div class="action-item">
                            <div>
                                <p class="action-item__title">{{ $pendingOrdersCount }} pembayaran menunggu verifikasi</p>
                                <p class="action-item__sub">Pemesanan Tiket</p>
                            </div>
                            <a href="{{ url('/admin/pemesanan-tiket') }}" class="action-item__btn">Buka</a>
                        </div>

                        <div class="action-item">
                            <div>
                                <p class="action-item__title">{{ $newReservationsCount }} reservasi rombongan baru</p>
                                <p class="action-item__sub">Reservasi Rombongan</p>
                            </div>
                            <a href="{{ url('/admin/reservasi-rombongan') }}" class="action-item__btn">Buka</a>
                        </div>

                        <div class="action-item">
                            <div>
                                <p class="action-item__title">{{ $unhandledFeedbackCount }} kritik &amp; saran belum dibalas</p>
                                <p class="action-item__sub">Kritik &amp; Saran</p>
                            </div>
                            <a href="{{ url('/admin/kritik-saran') }}" class="action-item__btn">Buka</a>
                        </div>
                    </div>
                </article>
            </section>

            <!-- Pemesanan Terbaru -->
            <section class="panel-card" aria-label="Pemesanan terbaru">
                <h2 class="panel-card__title">Pemesanan terbaru</h2>

                <div class="table-wrap">
                    <table class="orders-table" id="recent-orders-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Kunjungan</th>
                                <th>Tiket</th>
                                <th>Total</th>
                                <th>Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentOrders as $order)
                                @php
                                    $status = strtolower((string) ($order->status ?? 'pending'));
                                    $isVerified = in_array($status, ['verified', 'terverifikasi', 'confirmed', 'paid', 'lunas', 'disetujui'], true);
                                    $statusLabel = $isVerified ? 'Terverifikasi' : 'Menunggu verifikasi';
                                    $visitDate = $order->visit_date
                                        ? \Carbon\Carbon::parse($order->visit_date)->locale('id')->isoFormat('D MMM')
                                        : '-';
                                    $totalAmount = (int) ($order->total_price ?? $order->total ?? 0);
                                @endphp
                                <tr>
                                    <td>{{ $order->order_code ?? $order->code ?? ('PFV-' . $order->id) }}</td>
                                    <td>{{ $order->pic_name ?? $order->customer_name ?? $order->name ?? '-' }}</td>
                                    <td>{{ $visitDate }}</td>
                                    <td>{{ $order->quantity ?? $order->ticket_count ?? 0 }}</td>
                                    <td>Rp{{ number_format($totalAmount, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="status-badge {{ $isVerified ? 'status-badge--verified' : 'status-badge--pending' }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">Belum ada data pemesanan tiket.</td>
                                </tr>
                            @endforelse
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
        const searchInput = document.getElementById('dashboard-search');
        const orderRows = document.querySelectorAll('#recent-orders-table tbody tr');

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

        if (searchInput && orderRows.length > 0) {
            searchInput.addEventListener('input', (e) => {
                const keyword = e.target.value.trim().toLowerCase();
                orderRows.forEach((row) => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(keyword) ? '' : 'none';
                });
            });
        }
    </script>
</body>
</html>