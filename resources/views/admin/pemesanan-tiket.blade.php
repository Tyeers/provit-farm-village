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

            @if (session('success'))
                <div style="margin-bottom: 16px; padding: 12px 16px; border-radius: 10px; background: #e7f3ea; color: #1f4d2b;">
                    {{ session('success') }}
                </div>
            @endif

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

            @php
                $orderList = $orders ?? collect();
                $firstOrder = $orderList->first();
                $methodLabels = [
                    'transfer_bank' => 'Transfer Bank',
                    'qris' => 'QRIS',
                    'e_wallet' => 'E-Wallet',
                ];
            @endphp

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
                                @forelse ($orderList as $order)
                                    @php
                                        $badgeClass = match ($order->status) {
                                            'verified' => 'status-badge--verified',
                                            'rejected' => 'status-badge--rejected',
                                            default => 'status-badge--pending',
                                        };
                                        $statusLabel = match ($order->status) {
                                            'verified' => 'Terverifikasi',
                                            'rejected' => 'Ditolak',
                                            default => 'Menunggu verifikasi',
                                        };
                                        $methodLabel = $methodLabels[$order->payment_method] ?? $order->payment_method;
                                        $proofUrl = $order->payment_proof_path ? asset('storage/' . $order->payment_proof_path) : '';
                                    @endphp
                                    <tr
                                        class="{{ $loop->first ? 'is-selected' : '' }}"
                                        data-status="{{ $order->status }}"
                                        data-code="{{ $order->code }}"
                                        data-name="{{ $order->customer_name ?? 'Pengunjung Tiket' }}"
                                        data-whatsapp="{{ $order->whatsapp ?? '' }}"
                                        data-method="{{ $methodLabel }}"
                                        data-amount="Rp{{ number_format($order->total_amount, 0, ',', '.') }}"
                                        data-uploaded="{{ $order->created_at?->translatedFormat('d M Y, H.i') ?? '-' }}"
                                        data-visit="{{ $order->visit_date ? $order->visit_date->translatedFormat('d M Y') : '-' }}"
                                        data-proof="{{ $proofUrl }}"
                                    >
                                        <td>{{ $order->code }}</td>
                                        <td>{{ $order->customer_name ?? 'Pengunjung Tiket' }}</td>
                                        <td>{{ $order->visit_date ? $order->visit_date->translatedFormat('d M') : '-' }}</td>
                                        <td>{{ $order->quantity }}</td>
                                        <td>Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                        <td><span class="status-badge {{ $badgeClass }}">{{ $statusLabel }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" style="text-align: center; padding: 24px;">
                                            Belum ada pesanan tiket yang masuk.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </article>

                <aside class="panel-card" aria-label="Verifikasi Pembayaran">
                    <div class="verify-card__header">
                        <h2 class="verify-card__title">Verifikasi Pembayaran</h2>
                        <span id="verify-chip" class="verify-card__chip">
                            {{ $firstOrder ? ($firstOrder->code . ' · ' . ($firstOrder->customer_name ?? 'Pengunjung Tiket')) : '-' }}
                        </span>
                    </div>

                    <div class="verify-details">
                        <div class="verify-row">
                            <span class="verify-row__label">Metode</span>
                            <span id="verify-method" class="verify-row__value">
                                {{ $firstOrder ? ($methodLabels[$firstOrder->payment_method] ?? $firstOrder->payment_method) : '-' }}
                            </span>
                        </div>
                        <div class="verify-row">
                            <span class="verify-row__label">Nominal</span>
                            <span id="verify-amount" class="verify-row__value">
                                {{ $firstOrder ? ('Rp' . number_format($firstOrder->total_amount, 0, ',', '.')) : '-' }}
                            </span>
                        </div>
                        <div class="verify-row">
                            <span class="verify-row__label">Diunggah</span>
                            <span id="verify-uploaded" class="verify-row__value">
                                {{ $firstOrder?->created_at?->translatedFormat('d M Y, H.i') ?? '-' }}
                            </span>
                        </div>
                        <div class="verify-row">
                            <span class="verify-row__label">Tanggal kunjungan</span>
                            <span id="verify-visit" class="verify-row__value">
                                {{ $firstOrder && $firstOrder->visit_date ? $firstOrder->visit_date->translatedFormat('d M Y') : '-' }}
                            </span>
                        </div>
                        <div class="verify-row">
                            <span class="verify-row__label">Bukti bayar</span>
                            <span class="verify-row__value">
                                @if ($firstOrder && $firstOrder->payment_proof_path)
                                    <a id="verify-proof-link" href="{{ asset('storage/' . $firstOrder->payment_proof_path) }}" target="_blank" rel="noopener">Lihat Gambar</a>
                                @else
                                    <a id="verify-proof-link" href="#" style="display: none;" target="_blank" rel="noopener">Lihat Gambar</a>
                                    <span id="verify-proof-empty">-</span>
                                @endif
                            </span>
                        </div>
                    </div>

                    @php
                        $initialCode = $firstOrder?->code ?? 'PFV-0001';
                    @endphp
                    <div class="verify-actions">
                        <form id="form-approve" method="POST" action="{{ url('/admin/pemesanan-tiket/' . $initialCode . '/setujui') }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-approve" {{ $firstOrder ? '' : 'disabled' }}>Setujui</button>
                        </form>

                        <form id="form-reject" method="POST" action="{{ url('/admin/pemesanan-tiket/' . $initialCode . '/tolak') }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-reject" {{ $firstOrder ? '' : 'disabled' }}>Tolak</button>
                        </form>

                        <a
                            id="btn-wa-customer"
                            href="#"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn-outline-action"
                            style="display: none;"
                        >
                            WA Pelanggan
                        </a>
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

        const tabs = document.querySelectorAll('.filter-tab');
        const rows = document.querySelectorAll('#orders-table tbody tr[data-code]');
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
        const verifyProofLink = document.getElementById('verify-proof-link');
        const verifyProofEmpty = document.getElementById('verify-proof-empty');
        const formApprove = document.getElementById('form-approve');
        const formReject = document.getElementById('form-reject');
        const btnWaCustomer = document.getElementById('btn-wa-customer');

        function normalizeWa(raw) {
            const digits = String(raw || '').replace(/\D/g, '');
            if (!digits) return '';
            if (digits.startsWith('0')) return '62' + digits.slice(1);
            return digits;
        }

        function syncWaCustomerLink(dataset) {
            if (!btnWaCustomer) return;
            const phone = normalizeWa(dataset.whatsapp);
            if (!phone) {
                btnWaCustomer.style.display = 'none';
                btnWaCustomer.href = '#';
                return;
            }

            let statusText = 'MENUNGGU VERIFIKASI';
            let closingNote = 'Pesanan Anda sedang kami periksa dan akan segera dikonfirmasi.';

            if (dataset.status === 'verified') {
                statusText = 'DITERIMA / TERVERIFIKASI';
                closingNote = 'Pembayaran Anda telah diterima. Silakan tunjukkan pesan ini di loket saat kedatangan. Terima kasih!';
            } else if (dataset.status === 'rejected') {
                statusText = 'DITOLAK';
                closingNote = 'Mohon maaf, pembayaran Anda ditolak karena bukti belum valid. Silakan hubungi admin untuk informasi lebih lanjut.';
            }

            const text = [
                `Halo ${dataset.name || 'Kak'}, konfirmasi pesanan tiket *Provit Farm Village*:`,
                `- Kode: *${dataset.code}*`,
                `- Tanggal Kunjungan: *${dataset.visit}*`,
                `- Nominal: *${dataset.amount}*`,
                `- Status Pembayaran: *${statusText}*`,
                '',
                closingNote,
            ].join('\n');

            btnWaCustomer.href = `https://wa.me/${phone}?text=${encodeURIComponent(text)}`;
            btnWaCustomer.style.display = 'inline-flex';
        }

        function selectOrderRow(row) {
            rows.forEach((r) => r.classList.remove('is-selected'));
            row.classList.add('is-selected');

            const { code, name, method, amount, uploaded, visit, proof } = row.dataset;
            if (verifyChip) verifyChip.textContent = `${code} · ${name}`;
            if (verifyMethod) verifyMethod.textContent = method;
            if (verifyAmount) verifyAmount.textContent = amount;
            if (verifyUploaded) verifyUploaded.textContent = uploaded;
            if (verifyVisit) verifyVisit.textContent = visit;

            if (verifyProofLink) {
                if (proof) {
                    verifyProofLink.href = proof;
                    verifyProofLink.style.display = '';
                    if (verifyProofEmpty) verifyProofEmpty.style.display = 'none';
                } else {
                    verifyProofLink.href = '#';
                    verifyProofLink.style.display = 'none';
                    if (verifyProofEmpty) verifyProofEmpty.style.display = '';
                }
            }

            if (formApprove) formApprove.action = `{{ url('/admin/pemesanan-tiket') }}/${code}/setujui`;
            if (formReject) formReject.action = `{{ url('/admin/pemesanan-tiket') }}/${code}/tolak`;

            syncWaCustomerLink(row.dataset);
        }

        rows.forEach((row) => {
            row.addEventListener('click', () => selectOrderRow(row));
        });

        const initialSelected = document.querySelector('#orders-table tbody tr.is-selected') || rows[0];
        if (initialSelected) {
            syncWaCustomerLink(initialSelected.dataset);
        }
    </script>
</body>
</html>