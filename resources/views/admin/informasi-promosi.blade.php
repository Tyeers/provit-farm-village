<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin — Informasi &amp; Promosi | Provit Farm Village</title>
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
                        <h1 class="admin-page-title">Informasi &amp; Promosi</h1>
                        <p class="admin-page-subtitle">Kelola banner promo dan informasi yang tampil di website</p>
                    </div>
                </div>

                <div class="admin-topbar__actions">
                    <form method="GET" action="{{ route('admin.promotions.index') }}" class="admin-search">
                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="M21 21l-4.35-4.35" />
                        </svg>
                        <input
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            class="admin-search__input"
                            placeholder="Cari..."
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
                <div class="admin-alert">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="admin-alert admin-alert--error">{{ $errors->first() }}</div>
            @endif

            <!-- 3 KPI Cards -->
            <section class="kpi-grid kpi-grid--3" aria-label="Ringkasan Informasi dan Promosi">
                <article class="kpi-card">
                    <p class="kpi-card__label">Promo &amp; info aktif</p>
                    <p class="kpi-card__value">{{ $activeCount ?? 4 }}</p>
                </article>

                <article class="kpi-card">
                    <p class="kpi-card__label">Draft</p>
                    <p class="kpi-card__value">{{ $draftCount ?? 1 }}</p>
                </article>

                <article class="kpi-card">
                    <p class="kpi-card__label">Terjadwal</p>
                    <p class="kpi-card__value">{{ $scheduledCount ?? 1 }}</p>
                    <p class="kpi-card__meta">Contoh data</p>
                </article>
            </section>

            <!-- Filter Tabs -->
            <div class="page-toolbar">
                <div class="filter-tabs" role="tablist" aria-label="Filter jenis konten">
                    <button type="button" class="filter-tab filter-tab--active" data-filter="all">Semua</button>
                    <button type="button" class="filter-tab" data-filter="Promo">Promo</button>
                    <button type="button" class="filter-tab" data-filter="Informasi">Informasi</button>
                </div>
            </div>

            <!-- Workspace: Daftar Informasi & Promosi + Form Tambah / Edit -->
            <section class="ticket-workspace">
                <article class="panel-card">
                    <div class="panel-card__header">
                        <h2 class="panel-card__title">Daftar Informasi &amp; Promosi</h2>
                        <button type="button" id="btn-focus-promo" class="btn-terracotta btn-terracotta--sm">+ Tambah</button>
                    </div>

                    <div class="table-wrap">
                        <table class="orders-table" id="promotions-table">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Jenis</th>
                                    <th>Periode</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($promotions as $promo)
                                    <tr data-type="{{ $promo->type }}">
                                        <td>{{ $promo->title }}</td>
                                        <td>
                                            @if ($promo->type === 'Promo')
                                                <span class="badge-type-promo">Promo</span>
                                            @else
                                                <span class="badge-type-info">Info</span>
                                            @endif
                                        </td>
                                        <td>{{ $promo->period ?: ($promo->status === 'Draft' ? 'Belum dijadwalkan' : '—') }}</td>
                                        <td>
                                            @if ($promo->status === 'Aktif')
                                                <span class="status-badge status-badge--verified">Aktif</span>
                                            @elseif ($promo->status === 'Draft')
                                                <span class="status-badge status-badge--rejected">Draft</span>
                                            @else
                                                <span class="status-badge status-badge--pending">{{ $promo->status }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="table-inline-actions">
                                                <button
                                                    type="button"
                                                    class="table-action-link btn-edit-promo"
                                                    data-id="{{ $promo->id }}"
                                                    data-title="{{ $promo->title }}"
                                                    data-type="{{ $promo->type }}"
                                                    data-period="{{ $promo->period }}"
                                                    data-description="{{ $promo->description }}"
                                                    data-banner="{{ $promo->banner_path ? asset('storage/' . $promo->banner_path) : '' }}"
                                                >
                                                    Edit
                                                </button>
                                                <span>&middot;</span>
                                                <form method="POST" action="{{ route('admin.promotions.destroy', $promo) }}" onsubmit="return confirm('Hapus item ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="table-action-link table-action-link--danger">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr data-type="Promo">
                                        <td>Promo Liburan Akhir Tahun</td>
                                        <td><span class="badge-type-promo">Promo</span></td>
                                        <td>1&ndash;31 Des 2026</td>
                                        <td><span class="status-badge status-badge--verified">Aktif</span></td>
                                        <td>
                                            <div class="table-inline-actions">
                                                <button type="button" class="table-action-link">Edit</button>
                                                <span>&middot;</span>
                                                <button type="button" class="table-action-link table-action-link--danger">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr data-type="Promo">
                                        <td>Paket Edukasi Sekolah</td>
                                        <td><span class="badge-type-promo">Promo</span></td>
                                        <td>Sepanjang tahun</td>
                                        <td><span class="status-badge status-badge--verified">Aktif</span></td>
                                        <td>
                                            <div class="table-inline-actions">
                                                <button type="button" class="table-action-link">Edit</button>
                                                <span>&middot;</span>
                                                <button type="button" class="table-action-link table-action-link--danger">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr data-type="Informasi">
                                        <td>Info Jam Operasional</td>
                                        <td><span class="badge-type-info">Info</span></td>
                                        <td>&mdash;</td>
                                        <td><span class="status-badge status-badge--verified">Aktif</span></td>
                                        <td>
                                            <div class="table-inline-actions">
                                                <button type="button" class="table-action-link">Edit</button>
                                                <span>&middot;</span>
                                                <button type="button" class="table-action-link table-action-link--danger">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr data-type="Promo">
                                        <td>Promo Akhir Pekan Keluarga</td>
                                        <td><span class="badge-type-promo">Promo</span></td>
                                        <td>Belum dijadwalkan</td>
                                        <td><span class="status-badge status-badge--rejected">Draft</span></td>
                                        <td>
                                            <div class="table-inline-actions">
                                                <button type="button" class="table-action-link">Edit</button>
                                                <span>&middot;</span>
                                                <button type="button" class="table-action-link table-action-link--danger">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </article>

                <!-- Panel Form Tambah / Edit Promo -->
                <aside class="panel-card" aria-label="Tambah atau Edit Promo">
                    <h2 id="form-promo-title" class="souvenir-form__title">Tambah / Edit Promo</h2>

                    <form
                        id="promo-form"
                        method="POST"
                        action="{{ route('admin.promotions.store') }}"
                        enctype="multipart/form-data"
                    >
                        @csrf
                        <input type="hidden" name="_method" id="promo-form-method" value="POST">

                        <div class="form-group">
                            <label for="promo-title" class="form-group__label">Judul</label>
                            <input
                                type="text"
                                id="promo-title"
                                name="title"
                                value="{{ old('title') }}"
                                class="form-input"
                                placeholder="Contoh: Promo Liburan Akhir Tahun"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <span class="form-group__label">Jenis</span>
                            <input type="hidden" name="type" id="promo-type" value="{{ old('type', 'Promo') }}">
                            <div class="category-pills" role="group" aria-label="Pilih jenis">
                                @foreach (['Promo', 'Informasi'] as $typeOption)
                                    <button
                                        type="button"
                                        class="category-pill-btn {{ old('type', 'Promo') === $typeOption ? 'is-active' : '' }}"
                                        data-type="{{ $typeOption }}"
                                    >
                                        {{ $typeOption }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="promo-period" class="form-group__label">Periode</label>
                            <input
                                type="text"
                                id="promo-period"
                                name="period"
                                value="{{ old('period') }}"
                                class="form-input"
                                placeholder="1 Des 2026 – 31 Des 2026"
                            >
                        </div>

                        <div class="form-group">
                            <label for="promo-description" class="form-group__label">Deskripsi</label>
                            <textarea
                                id="promo-description"
                                name="description"
                                class="form-textarea"
                                placeholder="Tulis deskripsi singkat..."
                            >{{ old('description') }}</textarea>
                        </div>

                        <div class="form-group">
                            <span class="form-group__label">Banner promo</span>
                            <label for="promo-banner" class="upload-dropzone">
                                <span>&#8679; Unggah gambar</span>
                                <span class="upload-dropzone__hint">JPG / PNG &middot; maks. 5 MB</span>
                                <img id="banner-preview" class="upload-dropzone__preview" alt="Pratinjau banner">
                            </label>
                            <input
                                type="file"
                                id="promo-banner"
                                name="banner"
                                accept="image/jpeg,image/png"
                                class="is-hidden"
                            >
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-save-dark">Simpan</button>
                            <button type="button" id="btn-reset-promo" class="btn-cancel-outline">Batal</button>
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

        // Filter tab tabel (Semua / Promo / Informasi)
        const filterTabs = document.querySelectorAll('.filter-tab');
        const promoRows = document.querySelectorAll('#promotions-table tbody tr');

        filterTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                filterTabs.forEach((t) => t.classList.remove('filter-tab--active'));
                tab.classList.add('filter-tab--active');

                const selected = tab.dataset.filter;
                promoRows.forEach((row) => {
                    row.style.display = selected === 'all' || row.dataset.type === selected ? '' : 'none';
                });
            });
        });

        // Toggle jenis (Promo / Informasi) di form
        const typeInput = document.getElementById('promo-type');
        const typeBtns = document.querySelectorAll('.category-pill-btn');

        function setPromoType(type) {
            typeInput.value = type;
            typeBtns.forEach((btn) => {
                btn.classList.toggle('is-active', btn.dataset.type === type);
            });
        }

        typeBtns.forEach((btn) => {
            btn.addEventListener('click', () => setPromoType(btn.dataset.type));
        });

        // Pratinjau gambar banner
        const bannerInput = document.getElementById('promo-banner');
        const bannerPreview = document.getElementById('banner-preview');

        bannerInput.addEventListener('change', () => {
            const file = bannerInput.files?.[0];
            if (!file) {
                bannerPreview.classList.remove('is-visible');
                return;
            }
            const reader = new FileReader();
            reader.onload = (e) => {
                bannerPreview.src = e.target.result;
                bannerPreview.classList.add('is-visible');
            };
            reader.readAsDataURL(file);
        });

        // Mode Edit & Reset Form
        const promoForm = document.getElementById('promo-form');
        const formMethod = document.getElementById('promo-form-method');
        const formTitle = document.getElementById('form-promo-title');
        const titleInput = document.getElementById('promo-title');
        const periodInput = document.getElementById('promo-period');
        const descInput = document.getElementById('promo-description');
        const btnReset = document.getElementById('btn-reset-promo');
        const btnFocusAdd = document.getElementById('btn-focus-promo');
        const storeUrl = "{{ route('admin.promotions.store') }}";

        function resetPromoForm() {
            promoForm.action = storeUrl;
            formMethod.value = 'POST';
            formTitle.textContent = 'Tambah / Edit Promo';
            titleInput.value = '';
            periodInput.value = '';
            descInput.value = '';
            bannerInput.value = '';
            bannerPreview.src = '';
            bannerPreview.classList.remove('is-visible');
            setPromoType('Promo');
        }

        document.querySelectorAll('.btn-edit-promo').forEach((btn) => {
            btn.addEventListener('click', () => {
                const { id, title, type, period, description, banner } = btn.dataset;
                promoForm.action = `{{ url('/admin/informasi-promosi') }}/${id}`;
                formMethod.value = 'PUT';
                formTitle.textContent = `Edit: ${title}`;
                titleInput.value = title;
                periodInput.value = period || '';
                descInput.value = description || '';
                setPromoType(type);

                if (banner) {
                    bannerPreview.src = banner;
                    bannerPreview.classList.add('is-visible');
                } else {
                    bannerPreview.classList.remove('is-visible');
                }

                titleInput.focus();
            });
        });

        btnReset.addEventListener('click', resetPromoForm);
        btnFocusAdd.addEventListener('click', () => {
            resetPromoForm();
            titleInput.focus();
        });
    </script>
</body>
</html>