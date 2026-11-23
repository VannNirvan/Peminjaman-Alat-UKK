<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Halaman masuk portal Peminjaman Alat SMK Telekomunikasi DU.">
    <title>Masuk ke Sistem - Peminjaman Alat SMK Telekomunikasi DU</title>

    <link rel="icon" type="image/x-icon" href="data:image/x-icon;base64,AAABAAEAAQEAAAEAIAAwAAAAFgAAACgAAAABAAAAAQAAAAEAAAEAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAD///8AAAAAAA==">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #2563EB;
            --primary-dark: #1D4ED8;
            --primary-soft: #EFF6FF;
            --accent-blue: #DBEAFE;
            --accent-border: #BFDBFE;
            --navy: #0F172A;
            --text-body: #334155;
            --text-muted: #475569;
            --bg-canvas: #F8FAFC;
            --surface: #FFFFFF;
            --border: #E2E8F0;
            --emerald-bg: #ECFDF5;
            --emerald-ink: #065F46;
            --emerald-border: #A7F3D0;
            --amber-bg: #FFFBEB;
            --amber-ink: #92400E;
            --amber-border: #FDE68A;
            --danger-bg: #FEF2F2;
            --danger-ink: #991B1B;
            --danger-border: #FECACA;
            --radius-sm: 12px;
            --radius-md: 16px;
            --radius-lg: 20px;
            --radius-xl: 24px;
            --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            --font-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;
            --ease-out: cubic-bezier(0.22, 1, 0.36, 1);
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            overflow-x: clip;
        }

        body {
            font-family: var(--font-sans);
            font-size: 0.96rem;
            font-weight: 500;
            line-height: 1.55;
            color: var(--navy);
            background-color: var(--bg-canvas);
            min-height: 100dvh;
            -webkit-font-smoothing: antialiased;
        }

        a[href],
        button:not(:disabled),
        label[for],
        input[type="checkbox"]:not(:disabled) {
            cursor: pointer;
        }

        button:disabled {
            cursor: not-allowed;
            opacity: 0.65;
        }

        :focus-visible {
            outline: 2.5px solid var(--primary);
            outline-offset: 2px;
        }

        .auth-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.05fr);
            min-height: 100dvh;
        }

        /* Left Column: Form Pane */
        .auth-form-pane {
            background-color: var(--surface);
            padding: 2.5rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .auth-shell {
            width: 100%;
            max-width: 448px;
        }

        .auth-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 1.85rem;
        }

        .brand-lockup {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
            color: var(--navy);
        }

        .brand-lockup img {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.2);
        }

        .brand-title {
            display: block;
            font-size: 1rem;
            font-weight: 800;
            line-height: 1.18;
            color: var(--navy);
        }

        .brand-sub {
            display: block;
            font-size: 0.76rem;
            font-weight: 700;
            color: var(--primary);
        }

        .btn-back-home {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            min-height: 40px;
            padding: 0.45rem 0.9rem;
            border-radius: 9999px;
            border: 1px solid var(--border);
            background-color: var(--bg-canvas);
            color: var(--text-body);
            font-size: 0.84rem;
            font-weight: 700;
            text-decoration: none;
            transition: background-color 0.16s ease, color 0.16s ease, border-color 0.16s ease;
        }

        .btn-back-home:hover {
            background-color: var(--primary-soft);
            border-color: var(--accent-border);
            color: var(--primary);
        }

        .role-context-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.32rem 0.85rem;
            border-radius: 9999px;
            font-size: 0.78rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }

        .auth-heading {
            font-size: 1.8rem;
            font-weight: 800;
            letter-spacing: -0.028em;
            margin: 0 0 0.35rem 0;
        }

        .auth-sub {
            font-size: 0.94rem;
            color: var(--text-muted);
            margin: 0 0 1.5rem 0;
        }

        .notice-box {
            padding: 0.8rem 1rem;
            border-radius: var(--radius-sm);
            font-size: 0.88rem;
            font-weight: 700;
            margin-bottom: 1.15rem;
        }

        .notice-ok { background-color: var(--emerald-bg); border: 1px solid var(--emerald-border); color: var(--emerald-ink); }
        .notice-err { background-color: var(--danger-bg); border: 1px solid var(--danger-border); color: var(--danger-ink); }

        .field-group {
            margin-bottom: 1.1rem;
        }

        .field-label {
            display: block;
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 0.4rem;
        }

        .field-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .field-icon {
            position: absolute;
            left: 14px;
            width: 18px;
            height: 18px;
            color: var(--text-muted);
            pointer-events: none;
        }

        .field-input {
            width: 100%;
            min-height: 48px;
            padding: 0.65rem 2.75rem 0.65rem 2.75rem;
            font-family: var(--font-sans);
            font-size: 0.94rem;
            font-weight: 600;
            color: var(--navy);
            background-color: var(--bg-canvas);
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease;
        }

        .field-input:focus {
            background-color: var(--surface);
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
            outline: none;
        }

        .field-input.is-invalid {
            border-color: #DC2626;
            background-color: #FFFBFB;
        }

        .field-error {
            margin-top: 0.35rem;
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--danger-ink);
        }

        .btn-pw-toggle {
            position: absolute;
            right: 8px;
            width: 36px;
            height: 36px;
            border: none;
            border-radius: 8px;
            background: transparent;
            color: var(--text-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-pw-toggle:hover {
            background-color: #E2E8F0;
            color: var(--navy);
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.35rem;
        }

        .remember-row input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: var(--primary);
        }

        .remember-row label {
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--text-body);
        }

        .btn-submit-login {
            width: 100%;
            min-height: 48px;
            border-radius: var(--radius-sm);
            border: none;
            background: linear-gradient(135deg, #3B82F6 0%, #2563EB 60%, #1D4ED8 100%);
            color: #FFFFFF;
            font-family: var(--font-sans);
            font-size: 0.96rem;
            font-weight: 700;
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.24);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: transform 0.16s var(--ease-out), box-shadow 0.16s var(--ease-out);
        }

        .btn-submit-login:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(37, 99, 235, 0.3);
        }

        /* UKK Demo Accounts Box */
        .demo-card {
            margin-top: 1.5rem;
            background-color: var(--bg-canvas);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            overflow: hidden;
        }

        .demo-head {
            padding: 0.7rem 1rem;
            background-color: var(--primary-soft);
            border-bottom: 1px solid var(--accent-blue);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.82rem;
            font-weight: 800;
            color: var(--navy);
        }

        .demo-pill {
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.18rem 0.55rem;
            border-radius: 9999px;
            background-color: var(--surface);
            color: var(--primary);
            border: 1px solid var(--accent-border);
        }

        .demo-row {
            padding: 0.68rem 1rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
            transition: background-color 0.15s ease;
        }

        .demo-row:last-child {
            border-bottom: none;
        }

        .demo-row.is-selected {
            background-color: #EFF6FF;
        }

        .demo-row:hover {
            background-color: var(--surface);
        }

        .demo-badge {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.76rem;
            font-weight: 800;
            flex-shrink: 0;
        }

        .btn-demo-fill {
            min-height: 34px;
            padding: 0.25rem 0.65rem;
            border-radius: 8px;
            border: 1px solid var(--border);
            background-color: var(--surface);
            color: var(--navy);
            font-family: var(--font-sans);
            font-size: 0.76rem;
            font-weight: 700;
        }

        .btn-demo-fill:hover {
            border-color: var(--accent-border);
            color: var(--primary);
        }

        .btn-demo-go {
            min-height: 34px;
            padding: 0.25rem 0.75rem;
            border-radius: 8px;
            border: none;
            background-color: var(--primary);
            color: #FFFFFF;
            font-family: var(--font-sans);
            font-size: 0.76rem;
            font-weight: 700;
        }

        .btn-demo-go:hover {
            background-color: var(--primary-dark);
        }

        /* Right Column: 3D Enterprise Showcase */
        .auth-visual-pane {
            background:
                radial-gradient(circle at 20% 20%, rgba(191, 219, 254, 0.7) 0%, rgba(239, 246, 255, 0) 50%),
                linear-gradient(145deg, #EBF3FF 0%, #DBEAFE 52%, #EFF6FF 100%);
            border-left: 1px solid var(--accent-border);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .showcase-glass-card {
            width: 100%;
            max-width: 510px;
            background-color: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.95);
            border-radius: var(--radius-xl);
            padding: 1.5rem;
            box-shadow: 0 24px 52px rgba(37, 99, 235, 0.14);
        }

        .showcase-img-wrap {
            border-radius: var(--radius-lg);
            overflow: hidden;
            margin-bottom: 1.35rem;
            border: 1px solid var(--accent-blue);
        }

        .showcase-img-wrap img {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
        }

        .showcase-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .showcase-chip {
            font-size: 0.78rem;
            font-weight: 700;
            padding: 0.32rem 0.75rem;
            border-radius: 9999px;
            background-color: var(--primary-soft);
            color: var(--primary-dark);
            border: 1px solid var(--accent-blue);
        }

        @keyframes flashField {
            0% { background-color: #DBEAFE; border-color: var(--primary); }
            100% { background-color: var(--surface); border-color: var(--primary); }
        }

        .input-flash {
            animation: flashField 0.4s var(--ease-out);
        }

        @keyframes spinLoader {
            to { transform: rotate(360deg); }
        }

        .spinner-inline {
            width: 17px;
            height: 17px;
            border: 2.3px solid rgba(255, 255, 255, 0.35);
            border-top-color: #FFFFFF;
            border-radius: 50%;
            animation: spinLoader 0.65s linear infinite;
        }

        @media (max-width: 960px) {
            .auth-grid {
                grid-template-columns: minmax(0, 1fr);
            }
            .auth-visual-pane {
                display: none;
            }
            .auth-form-pane {
                padding: 1.75rem 1.25rem;
            }
        }
    </style>
</head>
<body>
    @php
        $reqRole = strtolower((string) request('role', ''));
        $defaultUsername = old('username', match($reqRole) {
            'admin' => 'admin',
            'petugas' => 'petugas',
            'peminjam', 'siswa' => 'peminjam',
            default => '',
        });
    @endphp

    <main class="auth-grid">
        <!-- Left Column: Login Form -->
        <section class="auth-form-pane" aria-labelledby="loginTitle">
            <div class="auth-shell">
                <div class="auth-topbar">
                    <a href="{{ route('landing') }}" class="brand-lockup">
                        <img src="{{ asset('images/logo-sarpras.svg') }}" alt="Logo SMK Telekomunikasi DU" width="40" height="40">
                        <span>
                            <span class="brand-title">Peminjaman Alat</span>
                            <span class="brand-sub">SMK Telekomunikasi DU</span>
                        </span>
                    </a>

                    <a href="{{ route('landing') }}" class="btn-back-home">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M19 12H5M11 6L5 12L11 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Beranda</span>
                    </a>
                </div>

                @if ($reqRole === 'peminjam' || $reqRole === 'siswa')
                    <div class="role-context-pill" style="background-color: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE;">
                        <span>Portal Peminjam (Siswa &amp; Guru)</span>
                    </div>
                @elseif ($reqRole === 'petugas')
                    <div class="role-context-pill" style="background-color: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0;">
                        <span>Portal Operasional Petugas Sarpras</span>
                    </div>
                @elseif ($reqRole === 'admin')
                    <div class="role-context-pill" style="background-color: #FFFBEB; color: #92400E; border: 1px solid #FDE68A;">
                        <span>Portal Pengelola Administrator</span>
                    </div>
                @endif

                <h1 class="auth-heading" id="loginTitle">Masuk ke Sistem</h1>
                <p class="auth-sub">
                    Masukkan kredensial akun sekolah Anda untuk mengakses layanan inventaris dan sirkulasi peminjaman alat.
                </p>

                @if (session('success'))
                    <div class="notice-box notice-ok" role="status">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="notice-box notice-err" role="alert">{{ session('error') }}</div>
                @endif

                <form action="{{ route('login') }}" method="POST" id="loginForm">
                    @csrf

                    <div class="field-group">
                        <label for="username" class="field-label">Username Akun</label>
                        <div class="field-wrap">
                            <svg class="field-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="2.2"/>
                                <path d="M5 20C5 16.7 8.1 14 12 14C15.9 14 19 16.7 19 20" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                            </svg>
                            <input type="text"
                                   class="field-input @error('username') is-invalid @enderror"
                                   id="username"
                                   name="username"
                                   value="{{ $defaultUsername }}"
                                   autocomplete="username"
                                   placeholder="Contoh: peminjam, petugas, atau admin"
                                   required
                                   autofocus>
                        </div>
                        @error('username')
                            <div class="field-error" role="alert">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field-group">
                        <label for="password" class="field-label">Kata Sandi</label>
                        <div class="field-wrap">
                            <svg class="field-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="5" y="11" width="14" height="10" rx="2.5" stroke="currentColor" stroke-width="2.2"/>
                                <path d="M8 11V7.5C8 5.3 9.8 3.5 12 3.5C14.2 3.5 16 5.3 16 7.5V11" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                            </svg>
                            <input type="password"
                                   class="field-input @error('password') is-invalid @enderror"
                                   id="password"
                                   name="password"
                                   autocomplete="current-password"
                                   placeholder="Masukkan kata sandi akun"
                                   required>
                            <button type="button" class="btn-pw-toggle" id="togglePasswordBtn" aria-label="Tampilkan atau sembunyikan kata sandi">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M2.5 12C4.5 7.5 8 5 12 5C16 5 19.5 7.5 21.5 12C19.5 16.5 16 19 12 19C8 19 4.5 16.5 2.5 12Z" stroke="currentColor" stroke-width="2.1" stroke-linejoin="round"/>
                                    <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2.1"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <div class="field-error" role="alert">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="remember-row">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label for="remember">Tetap masuk pada perangkat ini</label>
                    </div>

                    <button type="submit" class="btn-submit-login" id="submitBtn">
                        <span id="submitBtnText">Masuk ke Dashboard</span>
                        <svg id="submitBtnArrow" width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M5 12H19M13 6L19 12L13 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </form>

                <!-- Required UKK Demo Quick-Access Card -->
                <div class="demo-card">
                    <div class="demo-head">
                        <span>Akun Uji Coba Evaluasi UKK</span>
                        <span class="demo-pill">Klik Masuk Cepat</span>
                    </div>

                    <div class="demo-row {{ $reqRole === 'peminjam' ? 'is-selected' : '' }}">
                        <div style="display: flex; align-items: center; gap: 0.65rem; min-width: 0;">
                            <span class="demo-badge" style="background-color: #EFF6FF; color: #2563EB;">SW</span>
                            <div>
                                <div style="font-size: 0.84rem; font-weight: 800;">Peminjam (Siswa &amp; Guru)</div>
                                <div style="font-family: var(--font-mono); font-size: 0.74rem; color: var(--text-muted);">peminjam / password123</div>
                            </div>
                        </div>
                        <div style="display: flex; gap: 0.35rem;">
                            <button type="button" class="btn-demo-fill" onclick="fillCredential('peminjam', 'password123')">Isi</button>
                            <button type="button" class="btn-demo-go" onclick="loginDirect('peminjam', 'password123')">Masuk</button>
                        </div>
                    </div>

                    <div class="demo-row {{ $reqRole === 'petugas' ? 'is-selected' : '' }}">
                        <div style="display: flex; align-items: center; gap: 0.65rem; min-width: 0;">
                            <span class="demo-badge" style="background-color: #ECFDF5; color: #059669;">PT</span>
                            <div>
                                <div style="font-size: 0.84rem; font-weight: 800;">Petugas Sarpras</div>
                                <div style="font-family: var(--font-mono); font-size: 0.74rem; color: var(--text-muted);">petugas / password123</div>
                            </div>
                        </div>
                        <div style="display: flex; gap: 0.35rem;">
                            <button type="button" class="btn-demo-fill" onclick="fillCredential('petugas', 'password123')">Isi</button>
                            <button type="button" class="btn-demo-go" onclick="loginDirect('petugas', 'password123')">Masuk</button>
                        </div>
                    </div>

                    <div class="demo-row {{ $reqRole === 'admin' ? 'is-selected' : '' }}">
                        <div style="display: flex; align-items: center; gap: 0.65rem; min-width: 0;">
                            <span class="demo-badge" style="background-color: #FFFBEB; color: #B45309;">AD</span>
                            <div>
                                <div style="font-size: 0.84rem; font-weight: 800;">Administrator Sistem</div>
                                <div style="font-family: var(--font-mono); font-size: 0.74rem; color: var(--text-muted);">admin / password123</div>
                            </div>
                        </div>
                        <div style="display: flex; gap: 0.35rem;">
                            <button type="button" class="btn-demo-fill" onclick="fillCredential('admin', 'password123')">Isi</button>
                            <button type="button" class="btn-demo-go" onclick="loginDirect('admin', 'password123')">Masuk</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Right Column: 3D Visual Showcase -->
        <aside class="auth-visual-pane" aria-label="Ringkasan portal Peminjaman Alat SMK Telekomunikasi DU">
            <div class="showcase-glass-card">
                <div class="showcase-img-wrap">
                    <img src="{{ asset('images/hero-inventaris-3d.jpg') }}"
                         alt="Ilustrasi 3D peralatan laboratorium dan inventaris sekolah SMK Telekomunikasi DU"
                         width="560"
                         height="420"
                         fetchpriority="high">
                </div>
                <h2 style="font-size: 1.32rem; font-weight: 800; color: var(--navy); margin: 0 0 0.45rem 0;">
                    Sirkulasi Inventaris Sekolah yang Tertib &amp; Terukur
                </h2>
                <p style="font-size: 0.92rem; color: var(--text-body); margin: 0;">
                    Cek stok proyektor kelas, mikroskop laboratorium IPA, perlengkapan olahraga, hingga pantau jadwal pengembalian secara langsung sesuai peran Anda di sekolah.
                </p>
                <div class="showcase-badges">
                    <span class="showcase-chip">Multi-Role Otomatis</span>
                    <span class="showcase-chip">Trigger Stok Real-Time</span>
                    <span class="showcase-chip">Laporan Resmi PDF</span>
                </div>
            </div>
        </aside>
    </main>

    <script>
        const toggleBtn = document.getElementById('togglePasswordBtn');
        const passwordInput = document.getElementById('password');
        const loginForm = document.getElementById('loginForm');

        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', () => {
                const showPlain = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', showPlain ? 'text' : 'password');
                toggleBtn.innerHTML = showPlain
                    ? `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 3L21 21M10.6 10.6C10.2 11 10 11.5 10 12C10 13.1 10.9 14 12 14C12.5 14 13 13.8 13.4 13.4M6.5 6.7C4.8 8 3.4 9.8 2.5 12C4.5 16.5 8 19 12 19C13.8 19 15.5 18.5 17 17.5M12 5C16 5 19.5 7.5 21.5 12C20.9 13.4 20.1 14.6 19.1 15.6" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/></svg>`
                    : `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2.5 12C4.5 7.5 8 5 12 5C16 5 19.5 7.5 21.5 12C19.5 16.5 16 19 12 19C8 19 4.5 16.5 2.5 12Z" stroke="currentColor" stroke-width="2.1" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2.1"/></svg>`;
            });
        }

        function setSubmittingState() {
            const btn = document.getElementById('submitBtn');
            const txt = document.getElementById('submitBtnText');
            const arr = document.getElementById('submitBtnArrow');
            if (btn && txt) {
                btn.disabled = true;
                txt.textContent = 'Memverifikasi Akun...';
                if (arr) arr.outerHTML = '<span class="spinner-inline" aria-hidden="true"></span>';
            }
        }

        if (loginForm) {
            loginForm.addEventListener('submit', () => {
                if (loginForm.checkValidity()) {
                    setSubmittingState();
                }
            });
        }

        function fillCredential(user, pass) {
            const u = document.getElementById('username');
            const p = document.getElementById('password');
            if (u && p) {
                u.value = user;
                p.value = pass;
                [u, p].forEach(el => {
                    el.classList.remove('input-flash');
                    void el.offsetWidth;
                    el.classList.add('input-flash');
                });
                p.focus();
            }
        }

        function loginDirect(user, pass) {
            fillCredential(user, pass);
            if (loginForm) {
                setSubmittingState();
                loginForm.submit();
            }
        }
    </script>
</body>
</html>
