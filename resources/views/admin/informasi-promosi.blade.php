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
                        @if ($activeType !== 'Semua')
                            <input type="hidden" name="type" value="{{ $activeType }}">
                        @endif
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
                <div class="admin-alert admin-alert--error">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- 3 KPI Cards -->
            <section class="kpi-grid kpi-grid--3" aria-label="Ringkasan Informasi dan Promosi">
                <article class="kpi-card">
                    <p class="kpi-card__label">Promo &amp; info aktif</p>
                    <p class="kpi-card__value">{{ $activeCount }}</p>
                </article>

                <article class="kpi-card">
                    <p class="kpi-card__label">Draft</p>
                    <p class="kpi-card__value">{{ $draftCount }}</p>
                </article>

                <article class="kpi-card">
                    <p class="kpi-card__label">Terjadwal</p>
                    <p class="kpi-card__value">{{ $scheduledCount }}</p>
                    <p class="kpi-card__meta">Data dari database</p>
                </article>
            </section>

            <!-- Filter Tab -->
            <div class="filter-pills" role="tablist" aria-label="Filter jenis konten">
                <a
                    href="{{ route('admin.promotions.index', request()->only('search')) }}"
                    class="filter-pill {{ $activeType === 'Semua' ? 'is-active' : '' }}"
                >
                    Semua
                </a>
                <a
                    href="{{ route('admin.promotions.index', array_merge(request()->only('search'), ['type' => 'Promo'])) }}"
                    class="filter-pill {{ $activeType === 'Promo' ? 'is-active' : '' }}"
                >
                    Promo
                </a>
                <a
                    href="{{ route('admin.promotions.index', array_merge(request()->only('search'), ['type' => 'Informasi'])) }}"
                    class="filter-pill {{ $activeType === 'Informasi' ? 'is-active' : '' }}"
                >
                    Informasi
                </a>
            </div>

            <!-- Workspace: Tabel Daftar & Form Tambah/Edit -->
            <section class="souvenir-workspace">
                <div class="panel-card">
                    <div class="panel-card__header">
                        <h2 class="panel-card__title">Daftar Informasi &amp; Promosi</h2>
                        <button type="button" id="btn-add-promotion" class="btn-terracotta">+ Tambah</button>
                    </div>

                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>JUDUL</th>
                                    <th>JENIS</th>
                                    <th>PERIODE</th>
                                    <th>STATUS</th>
                                    <th>AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($promotions as $item)
                                    <tr>
                                        <td><strong>{{ $item->title }}</strong></td>
                                        <td>
                                            @if ($item->type === 'Promo')
                                                <span class="badge-type-promo">Promo</span>
                                            @else
                                                <span class="badge-type-info">Info</span>
                                            @endif
                                        </td>
                                        <td>{{ $item->period ?: '—' }}</td>
                                        <td>
                                            @if ($item->status === 'Aktif')
                                                <span class="status-badge status-badge--verified">Aktif</span>
                                            @elseif ($item->status === 'Terjadwal')
                                                <span class="status-badge status-badge--pending">Terjadwal</span>
                                            @else
                                                <span class="status-badge">Draft</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="table-actions">
                                                <button
                                                    type="button"
                                                    class="table-link-btn btn-edit-promotion"
                                                    data-id="{{ $item->id }}"
                                                    data-title="{{ $item->title }}"
                                                    data-type="{{ $item->type }}"
                                                    data-period="{{ $item->period }}"
                                                    data-status="{{ $item->status }}"
                                                    data-description="{{ $item->description }}"
                                                    data-banner="{{ $item->banner_path ? asset('storage/' . $item->banner_path) : '' }}"
                                                >
                                                    Edit
                                                </button>
                                                <span>&middot;</span>
                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.promotions.destroy', $item) }}"
                                                    class="inline-form"
                                                    onsubmit="return confirm('Hapus item ini?')"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="table-link-btn table-action-link--danger">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="kpi-card__meta">Belum ada data informasi atau promosi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Panel Form Tambah / Edit Promo -->
                <aside class="panel-card" aria-label="Tambah atau Edit Promo">
                    <h2 id="form-promotion-title" class="souvenir-form__title">Tambah / Edit Promo</h2>

                    <form
                        id="promotion-form"
                        method="POST"
                        action="{{ route('admin.promotions.store') }}"
                        enctype="multipart/form-data"
                    >
                        @csrf
                        <input type="hidden" name="_method" id="promotion-form-method" value="POST">

                        <div class="form-group">
                            <label for="promotion-title" class="form-group__label">Judul</label>
                            <input
                                type="text"
                                id="promotion-title"
                                name="title"
                                value="{{ old('title') }}"
                                class="form-input"
                                placeholder="Contoh: Promo Liburan Akhir Tahun"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <span class="form-group__label">Jenis</span>
                            <input type="hidden" name="type" id="promotion-type" value="{{ old('type', 'Promo') }}">
                            <div class="category-pills" role="group" aria-label="Pilih jenis">
                                @foreach (['Promo', 'Informasi'] as $kind)
                                    <button
                                        type="button"
                                        class="category-pill-btn {{ old('type', 'Promo') === $kind ? 'is-active' : '' }}"
                                        data-type="{{ $kind }}"
                                    >
                                        {{ $kind }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="promotion-period" class="form-group__label">Periode</label>
                            <input
                                type="text"
                                id="promotion-period"
                                name="period"
                                value="{{ old('period') }}"
                                class="form-input"
                                placeholder="1 Des 2026 – 31 Des 2026"
                            >
                        </div>

                        <div class="form-group">
                            <label for="promotion-status" class="form-group__label">Status</label>
                            <select id="promotion-status" name="status" class="form-input">
                                @foreach (['Aktif', 'Draft', 'Terjadwal'] as $st)
                                    <option value="{{ $st }}" {{ old('status', 'Aktif') === $st ? 'selected' : '' }}>
                                        {{ $st }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="promotion-description" class="form-group__label">Deskripsi</label>
                            <textarea
                                id="promotion-description"
                                name="description"
                                rows="3"
                                class="form-input"
                                placeholder="Tulis deskripsi singkat..."
                            >{{ old('description') }}</textarea>
                        </div>

                        <div class="form-group">
                            <span class="form-group__label">Banner promo</span>
                            <label for="promotion-banner" class="upload-dropzone">
                                <span>&#8679; Unggah gambar</span>
                                <span class="upload-dropzone__hint">JPG / PNG &middot; maks. 5 MB</span>
                                <img id="banner-preview" class="upload-dropzone__preview" alt="Pratinjau banner promo">
                            </label>
                            <input
                                type="file"
                                id="promotion-banner"
                                name="banner"
                                accept="image/jpeg,image/png"
                                class="is-hidden"
                            >
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-save-dark">Simpan</button>
                            <button type="button" id="btn-reset-promotion" class="btn-cancel-outline">Batal</button>
                        </div>
                    </form>
                </aside>
            </section>
        </main>
    </div>

    <script>
        (function () {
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

            const typeInput = document.getElementById('promotion-type');
            const typeBtns = document.querySelectorAll('.category-pill-btn[data-type]');

            function setActiveType(kind) {
                typeInput.value = kind;
                typeBtns.forEach((btn) => {
                    btn.classList.toggle('is-active', btn.dataset.type === kind);
                });
            }

            typeBtns.forEach((btn) => {
                btn.addEventListener('click', () => setActiveType(btn.dataset.type));
            });

            const bannerInput = document.getElementById('promotion-banner');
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

            const form = document.getElementById('promotion-form');
            const methodInput = document.getElementById('promotion-form-method');
            const formTitle = document.getElementById('form-promotion-title');
            const titleInput = document.getElementById('promotion-title');
            const periodInput = document.getElementById('promotion-period');
            const statusInput = document.getElementById('promotion-status');
            const descInput = document.getElementById('promotion-description');
            const btnReset = document.getElementById('btn-reset-promotion');
            const btnAdd = document.getElementById('btn-add-promotion');
            const storeUrl = "{{ route('admin.promotions.store') }}";

            function resetForm() {
                form.action = storeUrl;
                methodInput.value = 'POST';
                formTitle.textContent = 'Tambah / Edit Promo';
                titleInput.value = '';
                periodInput.value = '';
                statusInput.value = 'Aktif';
                descInput.value = '';
                bannerInput.value = '';
                bannerPreview.src = '';
                bannerPreview.classList.remove('is-visible');
                setActiveType('Promo');
            }

            document.querySelectorAll('.btn-edit-promotion').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const { id, title, type, period, status, description, banner } = btn.dataset;
                    form.action = `{{ url('/admin/informasi-promosi') }}/${id}`;
                    methodInput.value = 'PUT';
                    formTitle.textContent = `Edit: ${title}`;
                    titleInput.value = title;
                    periodInput.value = period === '—' ? '' : period;
                    statusInput.value = status || 'Aktif';
                    descInput.value = description || '';
                    bannerInput.value = '';
                    setActiveType(type || 'Promo');

                    if (banner) {
                        bannerPreview.src = banner;
                        bannerPreview.classList.add('is-visible');
                    } else {
                        bannerPreview.classList.remove('is-visible');
                    }

                    titleInput.focus();
                });
            });

            btnReset.addEventListener('click', resetForm);
            btnAdd.addEventListener('click', () => {
                resetForm();
                titleInput.focus();
            });
        })();
    </script>
</body>
</html>