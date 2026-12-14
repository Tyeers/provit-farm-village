<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin — Harga Tiket | Provit Farm Village</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
</head>
<body>
    <div class="admin-shell">
        @include('layouts.admin-sidebar')

        <main class="admin-main">
            <header class="admin-topbar">
                <div class="admin-topbar__left">
                    <button id="admin-menu-btn" type="button" class="admin-menu-btn" aria-label="Buka menu sidebar" aria-expanded="false">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="admin-page-title">Harga Tiket</h1>
                        <p class="admin-page-subtitle">Atur harga weekday dan weekend untuk setiap paket</p>
                    </div>
                </div>
            </header>

            @if (session('success'))
                <div style="margin-bottom: 16px; padding: 12px 16px; border-radius: 10px; background: #e7f3ea; color: #1f4d2b;">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" style="margin-bottom: 16px; padding: 12px 16px; border-radius: 10px; background: #fce8e6; color: #8a1c13;">
                    {{ $errors->first() }}
                </div>
            @endif

            <section class="panel-card">
                <h2 class="panel-card__title">Daftar Harga Paket</h2>
                <div class="table-wrap">
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>Paket Tiket</th>
                                <th>Weekday</th>
                                <th>Weekend &amp; Hari Libur</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ticketPrices as $ticketPrice)
                                <tr>
                                    <td>{{ $ticketPrice->package_name }}</td>
                                    <td colspan="3">
                                        <form method="POST" action="{{ route('admin.ticket-prices.update', $ticketPrice) }}" style="display: grid; grid-template-columns: repeat(2, minmax(120px, 1fr)) auto; gap: 12px; align-items: start;">
                                            @csrf
                                            @method('PATCH')
                                            <div>
                                                <label class="form-group__label" for="weekday-price-{{ $ticketPrice->id }}">Harga weekday</label>
                                                <input
                                                    id="weekday-price-{{ $ticketPrice->id }}"
                                                    class="form-input"
                                                    type="number"
                                                    name="weekday_price"
                                                    min="0"
                                                    max="10000000"
                                                    step="1000"
                                                    value="{{ $ticketPrice->weekday_price }}"
                                                    required
                                                >
                                            </div>
                                            <div>
                                                <label class="form-group__label" for="weekend-price-{{ $ticketPrice->id }}">Harga weekend</label>
                                                <input
                                                    id="weekend-price-{{ $ticketPrice->id }}"
                                                    class="form-input"
                                                    type="number"
                                                    name="weekend_price"
                                                    min="0"
                                                    max="10000000"
                                                    step="1000"
                                                    value="{{ $ticketPrice->weekend_price }}"
                                                    required
                                                >
                                            </div>
                                            <div style="padding-top: 25px;">
                                                <button type="submit" class="btn-approve">Simpan</button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p style="margin: 16px 0 0; color: #6b7280;">Harga baru berlaku untuk pemesanan berikutnya. Pesanan yang sudah dibuat tidak berubah.</p>
            </section>
        </main>
    </div>

    <script>
        const sidebarBtn = document.getElementById('admin-menu-btn');
        const sidebar = document.getElementById('admin-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');

        if (sidebarBtn && sidebar && backdrop) {
            sidebarBtn.addEventListener('click', () => {
                const shouldOpen = !sidebar.classList.contains('is-open');
                sidebar.classList.toggle('is-open', shouldOpen);
                backdrop.classList.toggle('is-open', shouldOpen);
                sidebarBtn.setAttribute('aria-expanded', String(shouldOpen));
            });
            backdrop.addEventListener('click', () => {
                sidebar.classList.remove('is-open');
                backdrop.classList.remove('is-open');
                sidebarBtn.setAttribute('aria-expanded', 'false');
            });
        }
    </script>
</body>
</html>
