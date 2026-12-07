<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin — Souvenir | Provit Farm Village</title>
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
                        <h1 class="admin-page-title">Souvenir</h1>
                        <p class="admin-page-subtitle">Kelola produk souvenir dan oleh-oleh</p>
                    </div>
                </div>

                <div class="admin-topbar__actions">
                    <form method="GET" action="{{ route('admin.souvenir.index') }}" class="admin-search">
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

                    <button type="button" id="btn-focus-add" class="btn-terracotta">+ Tambah Souvenir</button>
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
            <section class="kpi-grid kpi-grid--3" aria-label="Ringkasan Souvenir">
                <article class="kpi-card">
                    <p class="kpi-card__label">Total produk</p>
                    <p class="kpi-card__value">{{ $totalProducts ?? 12 }}</p>
                </article>

                <article class="kpi-card">
                    <p class="kpi-card__label">Stok menipis</p>
                    <p class="kpi-card__value">{{ $lowStockCount ?? 2 }}</p>
                    <p class="kpi-card__meta">Perlu restock</p>
                </article>

                <article class="kpi-card">
                    <p class="kpi-card__label">Kategori</p>
                    <p class="kpi-card__value">{{ $categoryCount ?? 4 }}</p>
                    <p class="kpi-card__meta">Susu, olahan, merchandise, UMKM</p>
                </article>
            </section>

            <!-- Workspace: Grid Produk & Form Tambah/Edit -->
            <section class="souvenir-workspace">
                <div class="souvenir-grid">
                    @forelse ($souvenirs as $item)
                        <article class="souvenir-card">
                            <div class="souvenir-card__thumb">
                                @if ($item->image_path)
                                    <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->name }}">
                                @else
                                    <span>Foto produk</span>
                                @endif
                            </div>

                            <h2 class="souvenir-card__title">{{ $item->name }}</h2>

                            <div class="souvenir-card__tags">
                                <span class="souvenir-tag">{{ $item->category }}</span>
                                @if ($item->stock <= 5)
                                    <span class="status-badge status-badge--pending">Stok menipis</span>
                                @else
                                    <span class="status-badge status-badge--verified">Tersedia</span>
                                @endif
                            </div>

                            <p class="souvenir-card__meta">
                                Rp{{ number_format($item->price, 0, ',', '.') }} &middot; Stok {{ $item->stock }}
                            </p>

                            <div class="souvenir-card__actions">
                                <button
                                    type="button"
                                    class="souvenir-card__btn btn-edit-souvenir"
                                    data-id="{{ $item->id }}"
                                    data-name="{{ $item->name }}"
                                    data-category="{{ $item->category }}"
                                    data-price="{{ $item->price }}"
                                    data-stock="{{ $item->stock }}"
                                    data-image="{{ $item->image_path ? asset('storage/' . $item->image_path) : '' }}"
                                >
                                    Edit
                                </button>

                                <form method="POST" action="{{ route('admin.souvenir.destroy', $item) }}" onsubmit="return confirm('Hapus souvenir ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="souvenir-card__btn">Hapus</button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <article class="souvenir-card">
                            <div class="souvenir-card__thumb"><span>Foto produk</span></div>
                            <h2 class="souvenir-card__title">Susu Kambing Segar</h2>
                            <div class="souvenir-card__tags">
                                <span class="souvenir-tag">Susu</span>
                                <span class="status-badge status-badge--verified">Tersedia</span>
                            </div>
                            <p class="souvenir-card__meta">Rp00.000 &middot; Stok 24</p>
                            <div class="souvenir-card__actions">
                                <button type="button" class="souvenir-card__btn">Edit</button>
                                <button type="button" class="souvenir-card__btn">Hapus</button>
                            </div>
                        </article>
                    @endforelse
                </div>

                <!-- Panel Form Tambah / Edit Souvenir -->
                <aside class="panel-card" aria-label="Tambah atau Edit Souvenir">
                    <h2 id="form-souvenir-title" class="souvenir-form__title">Tambah / Edit Souvenir</h2>

                    <form
                        id="souvenir-form"
                        method="POST"
                        action="{{ route('admin.souvenir.store') }}"
                        enctype="multipart/form-data"
                    >
                        @csrf
                        <input type="hidden" name="_method" id="form-method" value="POST">

                        <div class="form-group">
                            <label for="souvenir-name" class="form-group__label">Nama produk</label>
                            <input
                                type="text"
                                id="souvenir-name"
                                name="name"
                                value="{{ old('name') }}"
                                class="form-input"
                                placeholder="Contoh: Susu Kambing Segar"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <span class="form-group__label">Kategori</span>
                            <input type="hidden" name="category" id="souvenir-category" value="{{ old('category', 'Susu') }}">
                            <div class="category-pills" role="group" aria-label="Pilih kategori">
                                @foreach (['Susu', 'Olahan', 'Merchandise', 'UMKM'] as $cat)
                                    <button
                                        type="button"
                                        class="category-pill-btn {{ old('category', 'Susu') === $cat ? 'is-active' : '' }}"
                                        data-category="{{ $cat }}"
                                    >
                                        {{ $cat }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="souvenir-price" class="form-group__label">Harga</label>
                            <input
                                type="number"
                                id="souvenir-price"
                                name="price"
                                value="{{ old('price') }}"
                                min="0"
                                class="form-input"
                                placeholder="Rp 00.000"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="souvenir-stock" class="form-group__label">Stok</label>
                            <input
                                type="number"
                                id="souvenir-stock"
                                name="stock"
                                value="{{ old('stock', 24) }}"
                                min="0"
                                class="form-input"
                                placeholder="24"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <span class="form-group__label">Foto produk</span>
                            <label for="souvenir-image" class="upload-dropzone">
                                <span>&#8679; Unggah gambar</span>
                                <span class="upload-dropzone__hint">JPG / PNG &middot; maks. 5 MB</span>
                                <img id="image-preview" class="upload-dropzone__preview" alt="Pratinjau gambar">
                            </label>
                            <input
                                type="file"
                                id="souvenir-image"
                                name="image"
                                accept="image/jpeg,image/png"
                                class="is-hidden"
                            >
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-save-dark">Simpan</button>
                            <button type="button" id="btn-reset-form" class="btn-cancel-outline">Batal</button>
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

        // Pilih kategori pill
        const categoryInput = document.getElementById('souvenir-category');
        const categoryBtns = document.querySelectorAll('.category-pill-btn');

        function setActiveCategory(cat) {
            categoryInput.value = cat;
            categoryBtns.forEach((btn) => {
                btn.classList.toggle('is-active', btn.dataset.category === cat);
            });
        }

        categoryBtns.forEach((btn) => {
            btn.addEventListener('click', () => setActiveCategory(btn.dataset.category));
        });

        // Pratinjau file gambar sebelum diunggah
        const fileInput = document.getElementById('souvenir-image');
        const previewImg = document.getElementById('image-preview');

        fileInput.addEventListener('change', () => {
            const file = fileInput.files?.[0];
            if (!file) {
                previewImg.classList.remove('is-visible');
                return;
            }
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
                previewImg.classList.add('is-visible');
            };
            reader.readAsDataURL(file);
        });

        // Mode Edit & Reset Form
        const souvenirForm = document.getElementById('souvenir-form');
        const formMethod = document.getElementById('form-method');
        const formTitle = document.getElementById('form-souvenir-title');
        const nameInput = document.getElementById('souvenir-name');
        const priceInput = document.getElementById('souvenir-price');
        const stockInput = document.getElementById('souvenir-stock');
        const btnReset = document.getElementById('btn-reset-form');
        const btnFocusAdd = document.getElementById('btn-focus-add');
        const storeUrl = "{{ route('admin.souvenir.store') }}";

        function resetToCreateMode() {
            souvenirForm.action = storeUrl;
            formMethod.value = 'POST';
            formTitle.textContent = 'Tambah / Edit Souvenir';
            nameInput.value = '';
            priceInput.value = '';
            stockInput.value = '24';
            fileInput.value = '';
            fileInput.required = true;
            previewImg.src = '';
            previewImg.classList.remove('is-visible');
            setActiveCategory('Susu');
        }

        document.querySelectorAll('.btn-edit-souvenir').forEach((btn) => {
            btn.addEventListener('click', () => {
                const { id, name, category, price, stock, image } = btn.dataset;
                souvenirForm.action = `{{ url('/admin/souvenir') }}/${id}`;
                formMethod.value = 'PUT';
                formTitle.textContent = `Edit: ${name}`;
                nameInput.value = name;
                priceInput.value = price;
                stockInput.value = stock;
                fileInput.required = false;
                setActiveCategory(category);

                if (image) {
                    previewImg.src = image;
                    previewImg.classList.add('is-visible');
                } else {
                    previewImg.classList.remove('is-visible');
                }

                nameInput.focus();
            });
        });

        btnReset.addEventListener('click', resetToCreateMode);
        btnFocusAdd.addEventListener('click', () => {
            resetToCreateMode();
            nameInput.focus();
        });
    </script>
</body>
</html>