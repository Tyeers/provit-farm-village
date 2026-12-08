<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin — Kritik &amp; Saran | Provit Farm Village</title>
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
                        <h1 class="admin-page-title">Kritik &amp; Saran</h1>
                        <p class="admin-page-subtitle">Pantau masukan dan hubungi nomor HP pengirim untuk menanggapi</p>
                    </div>
                </div>

                <div class="admin-topbar__actions">
                    <form method="GET" action="{{ route('admin.feedback.index') }}" class="admin-search" role="search">
                        @if ($activeType !== 'Semua')
                            <input type="hidden" name="type" value="{{ $activeType }}" />
                        @endif
                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="M21 21l-4.35-4.35" />
                        </svg>
                        <input
                            id="feedback-search"
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            class="admin-search__input"
                            placeholder="Cari nama, no. HP, pesan..."
                        />
                    </form>

                    <button type="button" class="admin-notif-btn" aria-label="Notifikasi">
                        <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0h6z" />
                        </svg>
                    </button>
                </div>
            </header>

            @if (session('success'))
                <div class="admin-alert admin-alert--success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- KPI Cards -->
            <section class="kpi-grid" aria-label="Ringkasan Kritik dan Saran">
                <article class="kpi-card">
                    <p class="kpi-card__label">Belum ditanggapi</p>
                    <p class="kpi-card__value">{{ $unhandledCount }}</p>
                    <p class="kpi-card__meta">Perlu dihubungi</p>
                </article>

                <article class="kpi-card">
                    <p class="kpi-card__label">Sudah ditanggapi</p>
                    <p class="kpi-card__value">{{ $handledCount }}</p>
                    <p class="kpi-card__meta">Tercatat ditindaklanjuti</p>
                </article>

                <article class="kpi-card">
                    <p class="kpi-card__label">Total masuk</p>
                    <p class="kpi-card__value">{{ $totalCount }}</p>
                    <p class="kpi-card__meta">Data dari database</p>
                </article>
            </section>

            <!-- Filter Tabs -->
            <div class="filter-pills">
                @foreach (['Semua', 'Kritik', 'Saran', 'Pertanyaan'] as $tab)
                    <a
                        href="{{ $tab === 'Semua' ? route('admin.feedback.index', request()->only('search')) : route('admin.feedback.index', array_merge(request()->only('search'), ['type' => $tab])) }}"
                        class="filter-pill {{ $activeType === $tab ? 'is-active' : '' }}"
                    >
                        {{ $tab }}
                    </a>
                @endforeach
            </div>

            <!-- Daftar Kritik, Saran & Pertanyaan -->
            <section class="panel-card" aria-label="Daftar Kritik, Saran dan Pertanyaan">
                <div class="panel-card__header">
                    <h2 class="panel-card__title">Daftar Pesan Pengunjung</h2>
                </div>

                <div class="feedback-list">
                    @forelse ($feedbacks as $item)
                        <article class="feedback-item-card">
                            <div class="feedback-item-card__body">
                                <div class="feedback-item-card__top">
                                    <strong class="feedback-item-card__author">{{ $item->name }}</strong>
                                    <span class="feedback-item-card__phone">
                                        No. HP: <strong>{{ $item->phone }}</strong>
                                    </span>
                                    <span class="feedback-type-pill feedback-type-pill--{{ strtolower($item->type) }}">
                                        {{ $item->type }}
                                    </span>
                                    @if ($item->is_handled)
                                        <span class="status-badge status-badge--verified">Sudah ditanggapi</span>
                                    @else
                                        <span class="status-badge status-badge--pending">Belum ditanggapi</span>
                                    @endif
                                </div>

                                <p class="feedback-item-card__message">{{ $item->message }}</p>
                            </div>

                            <div class="feedback-item-card__actions">
                                @if ($item->whatsapp_url)
                                    <a
                                        href="{{ $item->whatsapp_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn-wa-contact"
                                    >
                                        Hubungi WA ({{ $item->phone }})
                                    </a>
                                @endif

                                @if (! $item->is_handled)
                                    <form method="POST" action="{{ route('admin.feedback.handled', $item) }}" class="inline-form">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-outline-action">Tandai Ditanggapi</button>
                                    </form>
                                @endif

                                <form
                                    method="POST"
                                    action="{{ route('admin.feedback.destroy', $item) }}"
                                    class="inline-form"
                                    onsubmit="return confirm('Hapus pesan ini?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="table-action-link table-action-link--danger">Hapus</button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <p class="kpi-card__meta">Belum ada kritik, saran, atau pertanyaan masuk.</p>
                    @endforelse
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
    </script>
</body>
</html>