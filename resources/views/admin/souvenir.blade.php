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

            <!-- 3 KPI Cards dari DB -->
            <section class="kpi-grid kpi-grid--3" aria-label="Ringkasan Souvenir">
                <article class="kpi-card">
                    <p class="kpi-card__label">Total produk</p>
                    <p class="kpi-card__value">{{ $totalProducts }}</p>
                </article>

                <article class="kpi-card">
                    <p class="kpi-card__label">Stok menipis</p>
                    <p class="kpi-card__value">{{ $lowStockCount }}</p>
                    <p class="kpi-card__meta">Perlu restock</p>
                </article>

                <article class="kpi-card">
                    <p class="kpi-card__label">Kategori</p>
                    <p class="kpi-card__value">{{ $categoryCount }}</p>
                    <p class="kpi-card__meta">Susu, olahan, merchandise, UMKM</p>
                </article>
            </section>

            <!-- Workspace: Grid Produk dari DB & Form Tambah/Edit -->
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
                        <article class="panel-card">
                            <p class="kpi-card__meta">Belum ada data souvenir di database.</p>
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
                                placeholder="25000"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="souvenir-stock" class="form-group__label">Stok</label>
                            <input
                                type="number"
                                id="souvenir-stock"
                                name="stock"
                                value="{{ old('stock', 0) }}"
                                min="0"
                                class="form-input"
                                placeholder="0"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="souvenir-image">Foto produk</label>

                            <input type="hidden" name="remove_image" id="remove-souvenir-image" value="0">

                            <label for="souvenir-image" class="upload-dropzone">
                                <span class="upload-dropzone__title">&uarr; Unggah gambar</span>
                                <span class="upload-dropzone__hint">JPG / PNG &middot; maks. 5 MB</span>
                            </label>

                            <input
                                type="file"
                                id="souvenir-image"
                                name="image"
                                accept="image/jpg,image/jpeg,image/png"
                                class="file-input-hidden"
                            >

                            <div id="image-preview-wrap" style="display: none; margin-top: 10px;">
                                <img id="image-preview" src="" alt="Preview foto produk" style="display: block; max-width: 100%; max-height: 160px; border-radius: 10px; object-fit: cover; margin-bottom: 8px;">
                                <button type="button" id="btn-remove-image" class="btn-remove-image">Hapus gambar</button>
                            </div>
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

        const fileInput = document.getElementById('souvenir-image');
        const previewWrap = document.getElementById('image-preview-wrap');
        const previewImg = document.getElementById('image-preview');
        const removeImageInput = document.getElementById('remove-souvenir-image');
        const btnRemoveImage = document.getElementById('btn-remove-image');

        const souvenirForm = document.getElementById('souvenir-form');
        const formMethod = document.getElementById('form-method');
        const formTitle = document.getElementById('form-souvenir-title');
        const nameInput = document.getElementById('souvenir-name');
        const priceInput = document.getElementById('souvenir-price');
        const stockInput = document.getElementById('souvenir-stock');
        const btnReset = document.getElementById('btn-reset-form');
        const btnFocusAdd = document.getElementById('btn-focus-add');
        const storeUrl = "{{ route('admin.souvenir.store') }}";

        function showPreview(src) {
            if (!previewWrap || !previewImg) return;
            previewImg.src = src;
            previewWrap.style.display = 'block';
        }

        function hidePreview(markForRemoval = false) {
            if (fileInput) fileInput.value = '';
            if (previewImg) previewImg.src = '';
            if (previewWrap) previewWrap.style.display = 'none';
            if (removeImageInput) {
                removeImageInput.value = markForRemoval ? '1' : '0';
            }
        }

        fileInput?.addEventListener('change', () => {
            const file = fileInput.files?.[0];
            if (!file) {
                hidePreview(false);
                return;
            }
            if (removeImageInput) removeImageInput.value = '0';
            const reader = new FileReader();
            reader.onload = (e) => {
                showPreview(e.target.result);
            };
            reader.readAsDataURL(file);
        });

        btnRemoveImage?.addEventListener('click', () => {
            const isEditMode = formMethod && formMethod.value === 'PUT';
            hidePreview(isEditMode);
        });

        function resetToCreateMode() {
            souvenirForm.action = storeUrl;
            formMethod.value = 'POST';
            formTitle.textContent = 'Tambah / Edit Souvenir';
            nameInput.value = '';
            priceInput.value = '';
            stockInput.value = '0';
            if (fileInput) fileInput.required = true;
            hidePreview(false);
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
                if (fileInput) fileInput.required = false;
                if (removeImageInput) removeImageInput.value = '0';
                setActiveCategory(category);

                if (image) {
                    showPreview(image);
                } else {
                    hidePreview(false);
                }

                nameInput.focus();
            });
        });

        btnReset?.addEventListener('click', resetToCreateMode);
        btnFocusAdd?.addEventListener('click', () => {
            resetToCreateMode();
            nameInput.focus();
        });
</script>
</body>
</html>