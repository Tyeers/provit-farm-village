<div id="sidebar-backdrop" class="admin-sidebar__backdrop"></div>

<aside id="admin-sidebar" class="admin-sidebar" aria-label="Navigasi Admin">
    <div>
        <a href="{{ url('/admin/dashboard') }}" class="admin-sidebar__brand">
            <span class="admin-sidebar__logo">P</span>
            <span class="admin-sidebar__brand-text">
                <span class="admin-sidebar__title">Provit Farm Village</span>
                <span class="admin-sidebar__subtitle">Panel Admin</span>
            </span>
        </a>

        <nav class="admin-sidebar__nav">
            <div>
                <ul class="admin-sidebar__list">
                    <li>
                        <a
                            href="{{ url('/admin/dashboard') }}"
                            class="admin-sidebar__link {{ request()->is('admin/dashboard') ? 'admin-sidebar__link--active' : '' }}"
                        >
                            Dashboard
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <span class="admin-sidebar__group-label">Transaksi</span>
                <ul class="admin-sidebar__list">
                    <li>
                        <a
                            href="{{ url('/admin/pemesanan-tiket') }}"
                            class="admin-sidebar__link {{ request()->is('admin/pemesanan-tiket*') ? 'admin-sidebar__link--active' : '' }}"
                        >
                            Pemesanan Tiket
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('admin.ticket-prices.index') }}"
                            class="admin-sidebar__link {{ request()->is('admin/harga-tiket*') ? 'admin-sidebar__link--active' : '' }}"
                        >
                            Harga Tiket
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ url('/admin/reservasi-rombongan') }}"
                            class="admin-sidebar__link {{ request()->is('admin/reservasi-rombongan*') ? 'admin-sidebar__link--active' : '' }}"
                        >
                            Reservasi Rombongan
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <span class="admin-sidebar__group-label">Konten</span>
                <ul class="admin-sidebar__list">
                    <li>
                        <a
                            href="{{ url('/admin/informasi-promosi') }}"
                            class="admin-sidebar__link {{ request()->is('admin/informasi-promosi*') ? 'admin-sidebar__link--active' : '' }}"
                        >
                            Informasi &amp; Promosi
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ url('/admin/kritik-saran') }}"
                            class="admin-sidebar__link {{ request()->is('admin/kritik-saran*') ? 'admin-sidebar__link--active' : '' }}"
                        >
                            Kritik &amp; Saran
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ url('/admin/souvenir') }}"
                            class="admin-sidebar__link {{ request()->is('admin/souvenir*') ? 'admin-sidebar__link--active' : '' }}"
                        >
                            Souvenir
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <span class="admin-sidebar__group-label">Laporan</span>
                <ul class="admin-sidebar__list">
                    <li>
                        <a
                            href="{{ url('/admin/rekap-pemesanan') }}"
                            class="admin-sidebar__link {{ request()->is('admin/rekap-pemesanan*') ? 'admin-sidebar__link--active' : '' }}"
                        >
                            Rekap Pemesanan
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>

    <div class="admin-sidebar__footer">
        <div class="admin-sidebar__profile">
            <span class="admin-sidebar__avatar">A</span>
            <div class="admin-sidebar__user-info">
                <span class="admin-sidebar__user-name">{{ Auth::user()->name ?? 'Admin' }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="admin-sidebar__logout">Keluar</button>
                </form>
            </div>
        </div>
    </div>
</aside>