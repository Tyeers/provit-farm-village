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

            @if (session('success'))
                <div class="admin-alert admin-alert--success" role="status" style="margin-bottom: 16px; padding: 12px 16px; border-radius: 10px; background: #e7f3ea; color: #1f4d2b;">
                    {{ session('success') }}
                </div>
            @endif

            <!-- 3 KPI Cards -->
            <section class="kpi-grid kpi-grid--3" aria-label="Ringkasan Reservasi Rombongan">
                <article class="kpi-card">
                    <p class="kpi-card__label">Reservasi baru</p>
                    <p class="kpi-card__value">{{ $newCount }}</p>
                    <p class="kpi-card__meta">Menunggu konfirmasi</p>
                </article>

                <article class="kpi-card">
                    <p class="kpi-card__label">Dikonfirmasi</p>
                    <p class="kpi-card__value">{{ $confirmedCount }}</p>
                </article>

                <article class="kpi-card">
                    <p class="kpi-card__label">Total peserta bulan ini</p>
                    <p class="kpi-card__value">{{ number_format($monthlyParticipants, 0, ',', '.') }}</p>
                    <p class="kpi-card__meta">Rombongan terkonfirmasi</p>
                </article>
            </section>

            <!-- Filter Status -->
            <div class="page-toolbar">
                <div class="filter-tabs" role="tablist" aria-label="Filter status reservasi">
                    <button type="button" class="filter-tab filter-tab--active" data-filter="all">Semua</button>
                    <button type="button" class="filter-tab" data-filter="baru">Baru</button>
                    <button type="button" class="filter-tab" data-filter="dikonfirmasi">Dikonfirmasi</button>
                    <button type="button" class="filter-tab" data-filter="ditolak">Ditolak</button>
                </div>
            </div>

            @php $firstReservation = $reservations->first(); @endphp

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
                                @forelse ($reservations as $reservation)
                                    @php
                                        $badgeClass = match ($reservation->status) {
                                            'dikonfirmasi' => 'status-badge--verified',
                                            'ditolak' => 'status-badge--rejected',
                                            default => 'status-badge--pending',
                                        };
                                        $statusLabel = ucfirst($reservation->status);
                                    @endphp
                                    <tr
                                        class="{{ $loop->first ? 'is-selected' : '' }}"
                                        data-id="{{ $reservation->id }}"
                                        data-status="{{ $reservation->status }}"
                                        data-institution="{{ $reservation->institution_name }}"
                                        data-type="{{ $reservation->group_type }}"
                                        data-date="{{ $reservation->visit_date->translatedFormat('d M Y') }}"
                                        data-participants="{{ $reservation->participant_count }} orang"
                                        data-pic="{{ $reservation->pic_name }}"
                                        data-whatsapp="{{ $reservation->whatsapp }}"
                                        data-note="{{ $reservation->admin_notes ?? '' }}"
                                    >
                                        <td>{{ $reservation->institution_name }}</td>
                                        <td>{{ $reservation->group_type }}</td>
                                        <td>{{ $reservation->visit_date->translatedFormat('d M') }}</td>
                                        <td>{{ $reservation->participant_count }}</td>
                                        <td><span class="status-badge {{ $badgeClass }}">{{ $statusLabel }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="text-align: center; padding: 24px;">
                                            Belum ada pengajuan reservasi rombongan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </article>

                <aside class="panel-card" aria-label="Detail Reservasi">
                    <div class="verify-card__header">
                        <h2 class="verify-card__title">Detail Reservasi</h2>
                        <span id="detail-institution" class="verify-card__chip">
                            {{ $firstReservation?->institution_name ?? '-' }}
                        </span>
                    </div>

                    <div class="verify-details">
                        <div class="verify-row">
                            <span class="verify-row__label">Jenis</span>
                            <span id="detail-type" class="verify-row__value">{{ $firstReservation?->group_type ?? '-' }}</span>
                        </div>
                        <div class="verify-row">
                            <span class="verify-row__label">Tanggal</span>
                            <span id="detail-date" class="verify-row__value">
                                {{ $firstReservation ? $firstReservation->visit_date->translatedFormat('d M Y') : '-' }}
                            </span>
                        </div>
                        <div class="verify-row">
                            <span class="verify-row__label">Peserta</span>
                            <span id="detail-participants" class="verify-row__value">
                                {{ $firstReservation ? $firstReservation->participant_count . ' orang' : '-' }}
                            </span>
                        </div>
                        <div class="verify-row">
                            <span class="verify-row__label">Penanggung jawab</span>
                            <span id="detail-pic" class="verify-row__value">{{ $firstReservation?->pic_name ?? '-' }}</span>
                        </div>
                        <div class="verify-row">
                            <span class="verify-row__label">WhatsApp</span>
                            <span id="detail-whatsapp" class="verify-row__value">{{ $firstReservation?->whatsapp ?? '-' }}</span>
                        </div>
                    </div>

                    @if ($firstReservation)
                        <form
                            id="reservation-action-form"
                            method="POST"
                            action="{{ route('admin.group-reservations.update', $firstReservation->id) }}"
                        >
                            @csrf
                            @method('PATCH')

                            <div class="detail-field">
                                <label for="admin-note" class="detail-field__label">Catatan admin</label>
                                <textarea
                                    id="admin-note"
                                    name="admin_note"
                                    class="detail-field__textarea"
                                    placeholder="Harga grup, jadwal show, dll."
                                >{{ $firstReservation->admin_notes }}</textarea>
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
                                >
                                    Tolak
                                </button>
                                <a
                                    id="btn-wa-pic"
                                    href="#"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="btn-outline-action"
                                    style="display: none;"
                                >
                                    WA Pelanggan
                                </a>
                            </div>
                        </form>
                    @endif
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
        const rows = document.querySelectorAll('#reservations-table tbody tr[data-id]');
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
        const waLinkBtn = document.getElementById('btn-wa-pic');
        const baseUpdateUrl = "{{ url('/admin/reservasi-rombongan') }}";

        let currentReservationMeta = {
            status: @json($firstReservation?->status ?? 'baru'),
            institution: @json($firstReservation?->institution_name ?? ''),
            type: @json($firstReservation?->group_type ?? ''),
            date: @json($firstReservation ? $firstReservation->visit_date->translatedFormat('d M Y') : ''),
            participants: @json($firstReservation ? $firstReservation->participant_count . ' orang' : ''),
            pic: @json($firstReservation?->pic_name ?? ''),
            whatsapp: @json($firstReservation?->whatsapp ?? ''),
        };

        function normalizeWaNumber(raw) {
            const digits = String(raw || '').replace(/\D/g, '');
            if (!digits) return '';
            if (digits.startsWith('0')) return '62' + digits.slice(1);
            if (digits.startsWith('8')) return '62' + digits;
            return digits;
        }

        function updateWaButtonHref() {
            if (!waLinkBtn) return;
            const phone = normalizeWaNumber(currentReservationMeta.whatsapp);
            if (!phone) {
                waLinkBtn.style.display = 'none';
                waLinkBtn.href = '#';
                return;
            }

            let statusText = 'MENUNGGU KONFIRMASI';
            let closingNote = 'Pengajuan reservasi Anda sedang kami tinjau dan akan segera dikonfirmasi.';

            if (currentReservationMeta.status === 'dikonfirmasi') {
                statusText = 'DITERIMA / DIKONFIRMASI';
                closingNote = 'Pengajuan reservasi rombongan Anda telah diterima. Silakan tunjukkan pesan ini kepada petugas loket saat kedatangan. Terima kasih!';
            } else if (currentReservationMeta.status === 'ditolak') {
                statusText = 'DITOLAK';
                closingNote = 'Mohon maaf, pengajuan reservasi rombongan Anda belum dapat kami terima. Silakan hubungi admin untuk informasi atau penjadwalan ulang.';
            }

            const noteText = (adminNote?.value || '').trim();
            const lines = [
                `Halo ${currentReservationMeta.pic || 'Kak/Bu'}, kami dari tim *Provit Farm Village* menindaklanjuti pengajuan reservasi rombongan:`,
                `- Instansi: *${currentReservationMeta.institution}* (${currentReservationMeta.type})`,
                `- Tanggal kunjungan: *${currentReservationMeta.date}*`,
                `- Jumlah peserta: *${currentReservationMeta.participants}*`,
                `- Status reservasi: *${statusText}*`,
            ];

            if (noteText) {
                lines.push(`- Catatan admin: ${noteText}`);
            }

            lines.push('', closingNote);

            waLinkBtn.href = `https://wa.me/${phone}?text=${encodeURIComponent(lines.join('\n'))}`;
            waLinkBtn.style.display = 'inline-flex';
        }

        adminNote?.addEventListener('input', updateWaButtonHref);

        rows.forEach((row) => {
            row.addEventListener('click', () => {
                rows.forEach((r) => r.classList.remove('is-selected'));
                row.classList.add('is-selected');

                const { id, status, institution, type, date, participants, pic, whatsapp, note } = row.dataset;
                if (detailInstitution) detailInstitution.textContent = institution;
                if (detailType) detailType.textContent = type;
                if (detailDate) detailDate.textContent = date;
                if (detailParticipants) detailParticipants.textContent = participants;
                if (detailPic) detailPic.textContent = pic;
                if (detailWhatsapp) detailWhatsapp.textContent = whatsapp;
                if (adminNote) adminNote.value = note || '';

                if (actionForm) {
                    actionForm.action = `${baseUpdateUrl}/${id}`;
                }

                currentReservationMeta = {
                    status: status || 'baru',
                    institution: institution || '',
                    type: type || '',
                    date: date || '',
                    participants: participants || '',
                    pic: pic || '',
                    whatsapp: whatsapp || '',
                };

                updateWaButtonHref();
            });
        });

        updateWaButtonHref();
    </script>
</body>
</html>