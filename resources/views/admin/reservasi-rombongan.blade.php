<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin — Reservasi Rombongan | Provit Farm Village</title>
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
                        <h1 class="admin-page-title">Reservasi Rombongan</h1>
                        <p class="admin-page-subtitle">Kelola pengajuan reservasi sekolah, komunitas, dan keluarga besar</p>
                    </div>
                </div>

                <div class="admin-topbar__actions">
                    <label class="admin-search" for="reservation-search">
                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="M21 21l-4.35-4.35" />
                        </svg>
                        <input id="reservation-search" type="search" class="admin-search__input" placeholder="Cari..." />
                    </label>

                    <button type="button" class="admin-notif-btn" aria-label="Notifikasi">
                        <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0h6z" />
                        </svg>
                    </button>
                </div>
            </header>

            <!-- 3 KPI Cards -->
            <section class="kpi-grid kpi-grid--3" aria-label="Ringkasan Reservasi Rombongan">
                <article class="kpi-card">
                    <p class="kpi-card__label">Reservasi baru</p>
                    <p class="kpi-card__value">3</p>
                    <p class="kpi-card__meta">Menunggu konfirmasi</p>
                </article>

                <article class="kpi-card">
                    <p class="kpi-card__label">Dikonfirmasi</p>
                    <p class="kpi-card__value">6</p>
                </article>

                <article class="kpi-card">
                    <p class="kpi-card__label">Total peserta bulan ini</p>
                    <p class="kpi-card__value">310</p>
                    <p class="kpi-card__meta">Contoh data</p>
                </article>
            </section>

            <!-- Filter Status -->
            <div class="page-toolbar">
                <div class="filter-tabs" role="tablist" aria-label="Filter status reservasi">
                    <button type="button" class="filter-tab filter-tab--active" data-filter="all">Semua</button>
                    <button type="button" class="filter-tab" data-filter="new">Baru</button>
                    <button type="button" class="filter-tab" data-filter="confirmed">Dikonfirmasi</button>
                    <button type="button" class="filter-tab" data-filter="rejected">Ditolak</button>
                </div>
            </div>

            <!-- Workspace: Tabel Reservasi & Detail Reservasi -->
            <section class="ticket-workspace">
                <article class="panel-card">
                    <h2 class="panel-card__title">Reservasi Rombongan</h2>

                    <div class="table-wrap">
                        <table class="orders-table" id="reservations-table">
                            <thead>
                                <tr>
                                    <th>Instansi</th>
                                    <th>Jenis</th>
                                    <th>Tanggal</th>
                                    <th>Peserta</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    class="is-selected"
                                    data-id="1"
                                    data-status="new"
                                    data-institution="SD Negeri 1 Purwokerto"
                                    data-type="Sekolah"
                                    data-date="18 Des 2026"
                                    data-participants="40 orang"
                                    data-pic="Bu Rina"
                                    data-whatsapp="+62 8xx-xxxx-xxxx"
                                    data-note=""
                                >
                                    <td>SD Negeri 1 Purwokerto</td>
                                    <td>Sekolah</td>
                                    <td>18 Des</td>
                                    <td>40</td>
                                    <td><span class="status-badge status-badge--pending">Baru</span></td>
                                </tr>
                                <tr
                                    data-id="2"
                                    data-status="confirmed"
                                    data-institution="Komunitas Bunda Ceria"
                                    data-type="Komunitas"
                                    data-date="20 Des 2026"
                                    data-participants="25 orang"
                                    data-pic="Mbak Ratna"
                                    data-whatsapp="+62 8xx-xxxx-xxxx"
                                    data-note="Paket edukasi + susu segar"
                                >
                                    <td>Komunitas Bunda Ceria</td>
                                    <td>Komunitas</td>
                                    <td>20 Des</td>
                                    <td>25</td>
                                    <td><span class="status-badge status-badge--verified">Dikonfirmasi</span></td>
                                </tr>
                                <tr
                                    data-id="3"
                                    data-status="new"
                                    data-institution="Keluarga Besar H. Ahmad"
                                    data-type="Keluarga"
                                    data-date="27 Des 2026"
                                    data-participants="30 orang"
                                    data-pic="Pak Ahmad"
                                    data-whatsapp="+62 8xx-xxxx-xxxx"
                                    data-note=""
                                >
                                    <td>Keluarga Besar H. Ahmad</td>
                                    <td>Keluarga</td>
                                    <td>27 Des</td>
                                    <td>30</td>
                                    <td><span class="status-badge status-badge--pending">Baru</span></td>
                                </tr>
                                <tr
                                    data-id="4"
                                    data-status="confirmed"
                                    data-institution="TK Pertiwi Sumbang"
                                    data-type="Sekolah"
                                    data-date="03 Jan 2027"
                                    data-participants="55 orang"
                                    data-pic="Bu Sri"
                                    data-whatsapp="+62 8xx-xxxx-xxxx"
                                    data-note="Jadwal show pagi pukul 09.00"
                                >
                                    <td>TK Pertiwi Sumbang</td>
                                    <td>Sekolah</td>
                                    <td>03 Jan</td>
                                    <td>55</td>
                                    <td><span class="status-badge status-badge--verified">Dikonfirmasi</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </article>

                <aside class="panel-card" aria-label="Detail Reservasi">
                    <div class="verify-card__header">
                        <h2 class="verify-card__title">Detail Reservasi</h2>
                        <span id="detail-institution" class="verify-card__chip">SD Negeri 1 Purwokerto</span>
                    </div>

                    <div class="verify-details">
                        <div class="verify-row">
                            <span class="verify-row__label">Jenis</span>
                            <span id="detail-type" class="verify-row__value">Sekolah</span>
                        </div>
                        <div class="verify-row">
                            <span class="verify-row__label">Tanggal</span>
                            <span id="detail-date" class="verify-row__value">18 Des 2026</span>
                        </div>
                        <div class="verify-row">
                            <span class="verify-row__label">Peserta</span>
                            <span id="detail-participants" class="verify-row__value">40 orang</span>
                        </div>
                        <div class="verify-row">
                            <span class="verify-row__label">Penanggung jawab</span>
                            <span id="detail-pic" class="verify-row__value">Bu Rina</span>
                        </div>
                        <div class="verify-row">
                            <span class="verify-row__label">WhatsApp</span>
                            <span id="detail-whatsapp" class="verify-row__value">+62 8xx-xxxx-xxxx</span>
                        </div>
                    </div>

                    <form id="reservation-action-form" method="POST" action="{{ url('/admin/reservasi-rombongan/1/konfirmasi') }}">
                        @csrf
                        @method('PATCH')

                        <div class="detail-field">
                            <label for="admin-note" class="detail-field__label">Catatan admin</label>
                            <textarea
                                id="admin-note"
                                name="admin_note"
                                class="detail-field__textarea"
                                placeholder="Harga grup, jadwal show, dll."
                            ></textarea>
                        </div>

                        <div class="verify-actions">
                            <button
                                type="submit"
                                name="action"
                                value="confirm"
                                class="btn-approve"
                            >
                                Konfirmasi
                            </button>
                            <button
                                type="submit"
                                name="action"
                                value="reject"
                                class="btn-reject"
                                formaction="{{ url('/admin/reservasi-rombongan/1/tolak') }}"
                            >
                                Tolak
                            </button>
                        </div>
                    </form>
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

        const tabs = document.querySelectorAll('.filter-tab');
        const rows = document.querySelectorAll('#reservations-table tbody tr');
        const searchInput = document.getElementById('reservation-search');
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

        const detailInstitution = document.getElementById('detail-institution');
        const detailType = document.getElementById('detail-type');
        const detailDate = document.getElementById('detail-date');
        const detailParticipants = document.getElementById('detail-participants');
        const detailPic = document.getElementById('detail-pic');
        const detailWhatsapp = document.getElementById('detail-whatsapp');
        const adminNote = document.getElementById('admin-note');
        const actionForm = document.getElementById('reservation-action-form');
        const rejectBtn = actionForm.querySelector('button[value="reject"]');

        rows.forEach((row) => {
            row.addEventListener('click', () => {
                rows.forEach((r) => r.classList.remove('is-selected'));
                row.classList.add('is-selected');

                const { id, institution, type, date, participants, pic, whatsapp, note } = row.dataset;
                detailInstitution.textContent = institution;
                detailType.textContent = type;
                detailDate.textContent = date;
                detailParticipants.textContent = participants;
                detailPic.textContent = pic;
                detailWhatsapp.textContent = whatsapp;
                adminNote.value = note || '';

                actionForm.action = `{{ url('/admin/reservasi-rombongan') }}/${id}/konfirmasi`;
                rejectBtn.setAttribute('formaction', `{{ url('/admin/reservasi-rombongan') }}/${id}/tolak`);
            });
        });
    </script>
</body>
</html>