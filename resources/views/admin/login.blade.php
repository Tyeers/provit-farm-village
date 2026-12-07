<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin — Login | Provit Farm Village</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
</head>
<body>
    <div class="auth-shell">
        <section class="auth-brand-panel" aria-label="Identitas Provit Farm Village">
            <div class="auth-brand-panel__top">
                <span class="auth-brand-panel__logo">P</span>
                <span class="auth-brand-panel__brand-name">Provit Farm Village</span>
            </div>

            <div class="auth-brand-panel__hero">
                <h1 class="auth-brand-panel__headline">
                    Kelola tiket, reservasi, dan promosi dalam satu panel.
                </h1>
                <p class="auth-brand-panel__desc">
                    Panel admin Provit Farm Village untuk memantau pemesanan, memverifikasi pembayaran, dan mengelola konten.
                </p>
            </div>

            <div class="auth-brand-panel__footer">
                &copy; {{ date('Y') }} Provit Farm Village
            </div>
        </section>

        <main class="auth-form-panel">
            <div class="auth-card">
                <h2 class="auth-card__title">Masuk Admin</h2>
                <p class="auth-card__subtitle">Masukkan akun admin untuk mengakses panel.</p>

                @if ($errors->any())
                    <div class="auth-error" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.attempt') }}">
                    @csrf

                    <div class="auth-field">
                        <label for="login" class="auth-field__label">Email / Username</label>
                        <input
                            id="login"
                            type="text"
                            name="login"
                            value="{{ old('login') }}"
                            class="auth-field__input"
                            placeholder="admin@provitfarmvillage.id"
                            autocomplete="username"
                            required
                            autofocus
                        />
                    </div>

                    <div class="auth-field">
                        <label for="password" class="auth-field__label">Kata sandi</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="auth-field__input"
                            placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;"
                            autocomplete="current-password"
                            required
                        />
                    </div>

                    <div class="auth-options">
                        <label for="remember" class="auth-remember">
                            <input
                                id="remember"
                                type="checkbox"
                                name="remember"
                                value="1"
                                class="auth-remember__checkbox"
                                {{ old('remember') ? 'checked' : '' }}
                            />
                            <span>Ingat saya</span>
                        </label>

                        <a href="{{ url('/forgot-password') }}" class="auth-forgot-link">
                            Lupa kata sandi?
                        </a>
                    </div>

                    <button type="submit" class="auth-submit-btn">Masuk</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>