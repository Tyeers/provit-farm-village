<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin — Pemesanan Tiket | Provit Farm Village</title>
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
                        <h1 class="admin-page-title">Pemesanan Tiket</h1>
                        <p class="admin-page-subtitle">Kelola pesanan dan verifikasi pembayaran</p>
                    </div>
                </div>

                <div class="admin-topbar__actions">
                    <label class="admin-search" for="ticket-search">
                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="M21 21l-4.35-4.35" />
                        </svg>
                        <input id="ticket-search" type="search" class="admin-search__input" placeholder="Cari..." />
                    </label>

                    <button type="button" class="admin-notif-btn" aria-label="Notifikasi">
                        <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0h6z" />
                        </svg>
                    </button>
                </div>
            </header>

            <!-- Filter & Ekspor -->
            <div class="page-toolbar">
                <div class="filter-tabs" role="tablist" aria-label="Filter status pembayaran">
                    <button type="button" class="filter-tab filter-tab--active" data-filter="all">Semua</button>
                    <button type="button" class="filter-tab" data-filter="pending">Menunggu verifikasi</button>
                    <button type="button" class="filter-tab" data-filter="verified">Terverifikasi</button>
                    <button type="button" class="filter-tab" data-filter="rejected">Ditolak</button>
                </div>

                <a href="{{ url('/admin/pesanan-tiket/export') }}" class="btn-outline-action">Ekspor Excel</a>
            </div>

            <!-- Workspace: Daftar Pemesanan & Verifikasi Pembayaran -->
            <section class="ticket-workspace">
                <article class="panel-card">
                    <h2 class="panel-card__title">Daftar Pemesanan</h2>

                    <div class="table-wrap">
                        <table class="orders-table" id="orders-table">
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
                                <tr
                                    class="is-selected"
                                    data-status="pending"
                                    data-code="PFV-0001"
                                    data-name="Budi S."
                                    data-method="Transfer Bank"
                                    data-amount="Rp55.000"
                                    data-uploaded="11 Des 2026, 14.20"
                                    data-visit="12 Des 2026"
                                >
                                    <td>PFV-0001</td>
                                    <td>Budi S.</td>
                                    <td>12 Des</td>
                                    <td>2</td>
                                    <td>Rp55.000</td>
                                    <td><span class="status-badge status-badge--pending">Menunggu verifikasi</span></td>
                                </tr>
                                <tr
                                    data-status="verified"
                                    data-code="PFV-0002"
                                    data-name="Siti R."
                                    data-method="QRIS"
                                    data-amount="Rp80.000"
                                    data-uploaded="11 Des 2026, 15.05"
                                    data-visit="12 Des 2026"
                                >
                                    <td>PFV-0002</td>
                                    <td>Siti R.</td>
                                    <td>12 Des</td>
                                    <td>4</td>
                                    <td>Rp80.000</td>
                                    <td><span class="status-badge status-badge--verified">Terverifikasi</span></td>
                                </tr>
                                <tr
                                    data-status="pending"
                                    data-code="PFV-0003"
                                    data-name="Andi P."
                                    data-method="Transfer Bank"
                                    data-amount="Rp45.000"
                                    data-uploaded="12 Des 2026, 09.12"
                                    data-visit="13 Des 2026"
                                >
                                    <td>PFV-0003</td>
                                    <td>Andi P.</td>
                                    <td>13 Des</td>
                                    <td>3</td>
                                    <td>Rp45.000</td>
                                    <td><span class="status-badge status-badge--pending">Menunggu verifikasi</span></td>
                                </tr>
                                <tr
                                    data-status="rejected"
                                    data-code="PFV-0004"
                                    data-name="Dewi L."
                                    data-method="Transfer Bank"
                                    data-amount="Rp30.000"
                                    data-uploaded="12 Des 2026, 10.40"
                                    data-visit="13 Des 2026"
                                >
                                    <td>PFV-0004</td>
                                    <td>Dewi L.</td>
                                    <td>13 Des</td>
                                    <td>2</td>
                                    <td>Rp30.000</td>
                                    <td><span class="status-badge status-badge--rejected">Ditolak</span></td>
                                </tr>
                                <tr
                                    data-status="verified"
                                    data-code="PFV-0005"
                                    data-name="Rudi H."
                                    data-method="QRIS"
                                    data-amount="Rp95.000"
                                    data-uploaded="12 Des 2026, 11.18"
                                    data-visit="14 Des 2026"
                                >
                                    <td>PFV-0005</td>
                                    <td>Rudi H.</td>
                                    <td>14 Des</td>
                                    <td>5</td>
                                    <td>Rp95.000</td>
                                    <td><span class="status-badge status-badge--verified">Terverifikasi</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </article>

                <aside class="panel-card" aria-label="Verifikasi Pembayaran">
                    <div class="verify-card__header">
                        <h2 class="verify-card__title">Verifikasi Pembayaran</h2>
                        <span id="verify-chip" class="verify-card__chip">PFV-0001 &middot; Budi S.</span>
                    </div>

                    <div class="verify-details">
                        <div class="verify-row">
                            <span class="verify-row__label">Metode</span>
                            <span id="verify-method" class="verify-row__value">Transfer Bank</span>
                        </div>
                        <div class="verify-row">
                            <span class="verify-row__label">Nominal</span>
                            <span id="verify-amount" class="verify-row__value">Rp55.000</span>
                        </div>
                        <div class="verify-row">
                            <span class="verify-row__label">Diunggah</span>
                            <span id="verify-uploaded" class="verify-row__value">11 Des 2026, 14.20</span>
                        </div>
                        <div class="verify-row">
                            <span class="verify-row__label">Tanggal kunjungan</span>
                            <span id="verify-visit" class="verify-row__value">12 Des 2026</span>
                        </div>
                    </div>

                    <div class="verify-actions">
                        <form id="form-approve" method="POST" action="{{ url('/admin/pesanan-tiket/PFV-0001/setujui') }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-approve">Setujui</button>
                        </form>

                        <form id="form-reject" method="POST" action="{{ url('/admin/pesanan-tiket/PFV-0001/tolak') }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-reject">Tolak</button>
                        </form>
                    </div>
                </aside>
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

        // Filter tab & pemilihan baris pesanan
        const tabs = document.querySelectorAll('.filter-tab');
        const rows = document.querySelectorAll('#orders-table tbody tr');
        const searchInput = document.getElementById('ticket-search');

        let activeFilter = 'all';

        function applyFilters() {
            const query = (searchInput?.value || '').trim().toLowerCase();
            rows.forEach((row) => {
                const status = row.dataset.status;
                const text = row.textContent.toLowerCase();
                const matchStatus = activeFilter === 'all' || status === activeFilter;
                const matchSearch = !query || text.includes(query);
                row.style.display = matchStatus && matchSearch ? '' : 'none';
            });
        }

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                tabs.forEach((t) => t.classList.remove('filter-tab--active'));
                tab.classList.add('filter-tab--active');
                activeFilter = tab.dataset.filter;
                applyFilters();
            });
        });

        searchInput?.addEventListener('input', applyFilters);

        const verifyChip = document.getElementById('verify-chip');
        const verifyMethod = document.getElementById('verify-method');
        const verifyAmount = document.getElementById('verify-amount');
        const verifyUploaded = document.getElementById('verify-uploaded');
        const verifyVisit = document.getElementById('verify-visit');
        const formApprove = document.getElementById('form-approve');
        const formReject = document.getElementById('form-reject');

        rows.forEach((row) => {
            row.addEventListener('click', () => {
                rows.forEach((r) => r.classList.remove('is-selected'));
                row.classList.add('is-selected');

                const { code, name, method, amount, uploaded, visit } = row.dataset;
                verifyChip.textContent = `${code} · ${name}`;
                verifyMethod.textContent = method;
                verifyAmount.textContent = amount;
                verifyUploaded.textContent = uploaded;
                verifyVisit.textContent = visit;

                formApprove.action = `{{ url('/admin/pesanan-tiket') }}/${code}/setujui`;
                formReject.action = `{{ url('/admin/pesanan-tiket') }}/${code}/tolak`;
            });
        });
    </script>
</body>
</html>