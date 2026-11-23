<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Utama') - Peminjaman Alat SMK Telekomunikasi DU</title>

    <!-- Transparent Favicon -->
    <link rel="icon" type="image/x-icon" href="data:image/x-icon;base64,AAABAAEAAQEAAAEAIAAwAAAAFgAAACgAAAABAAAAAQAAAAEAAAEAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAD///8AAAAAAA==">
    <link rel="shortcut icon" type="image/x-icon" href="data:image/x-icon;base64,AAABAAEAAQEAAAEAIAAwAAAAFgAAACgAAAABAAAAAQAAAAEAAAEAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAD///8AAAAAAA==">

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-body: #F8FAFC;
            --surface: #FFFFFF;
            --surface-subtle: #F8FAFE;
            --border: #E4ECF7;
            --border-strong: #CBD5E1;
            --text-primary: #0F172A;
            --text-secondary: #334155;
            --text-muted: #475569;
            --primary: #2563EB;
            --primary-dark: #1D4ED8;
            --primary-light: #EFF6FF;
            --border-blue: #DBEAFE;
            --amber-bg: #FFFBEB;
            --amber-ink: #92400E;
            --amber-border: #FCD34D;
            --emerald-bg: #ECFDF5;
            --emerald-ink: #065F46;
            --emerald-border: #6EE7B7;
            --crimson-bg: #FEF2F2;
            --crimson-ink: #991B1B;
            --crimson-border: #FCA5A5;
            --slate-bg: #F1F5F9;
            --slate-ink: #1E293B;
            --slate-border: #CBD5E1;
            --shadow-card: 0 10px 28px rgba(15, 23, 42, 0.045);
            --shadow-card-hover: 0 16px 36px rgba(37, 99, 235, 0.085);
            --radius-sm: 12px;
            --radius: 16px;
            --radius-lg: 20px;
            --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --font-mono: 'JetBrains Mono', monospace;
            --sidebar-width: 276px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            overflow-x: clip;
        }

        body {
            font-family: var(--font-sans);
            font-size: 0.95rem;
            font-weight: 500;
            line-height: 1.55;
            background: radial-gradient(ellipse 85% 300px at 50% 0%, rgba(219, 234, 254, 0.42) 0%, rgba(248, 250, 252, 0) 100%), var(--bg-body);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            margin: 0;
            -webkit-font-smoothing: antialiased;
        }

        @keyframes btnSpin {
            to { transform: rotate(360deg); }
        }

        .btn-spinner-sm {
            width: 15px;
            height: 15px;
            border: 2px solid rgba(255, 255, 255, 0.38);
            border-top-color: currentColor;
            border-radius: 50%;
            display: inline-block;
            animation: btnSpin 0.65s linear infinite;
            flex-shrink: 0;
        }

        /* High-Contrast Bootstrap Text Overrides for Maximum Readability */
        .text-dark { color: var(--text-primary) !important; }
        .text-secondary { color: var(--text-secondary) !important; }
        .text-muted { color: var(--text-muted) !important; }
        .text-primary { color: var(--primary) !important; }

        .font-mono {
            font-family: var(--font-mono) !important;
            font-variant-numeric: tabular-nums;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        /* Base Interaction Affordances & Keyboard Focus (WCAG 2.2) */
        a[href],
        button:not(:disabled),
        summary,
        select:not(:disabled),
        label[for],
        input[type="checkbox"]:not(:disabled),
        input[type="radio"]:not(:disabled),
        [role="button"]:not([aria-disabled="true"]) {
            cursor: pointer;
        }

        button:disabled,
        input:disabled,
        select:disabled,
        textarea:disabled,
        [aria-disabled="true"] {
            cursor: not-allowed;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible,
        summary:focus-visible,
        [tabindex]:focus-visible {
            outline: 2.5px solid var(--primary) !important;
            outline-offset: 2px !important;
        }

        .skip-link {
            position: fixed;
            top: -100px;
            left: 1rem;
            z-index: 10000;
            background-color: var(--primary);
            color: #FFFFFF;
            font-weight: 700;
            padding: 0.65rem 1.1rem;
            border-radius: var(--radius-sm);
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(29, 78, 216, 0.28);
            transition: transform 0.15s ease;
        }

        .skip-link:focus {
            top: 1rem;
            color: #FFFFFF;
        }

        /* =========================================================
           DESIGNED NAVIGATION SHELL (SIDEBAR + MOBILE SHEET)
           ========================================================= */
        .sidebar-backdrop {
            position: fixed;
            inset: 0;
            background-color: rgba(11, 19, 36, 0.42);
            backdrop-filter: blur(2px);
            z-index: 1035;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.2s ease, visibility 0.2s ease;
        }

        .sidebar-backdrop.show {
            opacity: 1;
            visibility: visible;
        }

        .app-sidebar {
            width: var(--sidebar-width);
            background-color: var(--surface);
            color: var(--text-primary);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-right: 1px solid var(--border);
            box-shadow: 4px 0 24px rgba(11, 19, 36, 0.025);
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .sidebar-brand {
            padding: 1.15rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            border-bottom: 1px solid var(--border);
            text-decoration: none;
            color: var(--text-primary);
            min-height: 70px;
        }

        .sidebar-brand-title {
            font-size: 0.98rem;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: -0.02em;
            line-height: 1.2;
        }

        .sidebar-brand-sub {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--text-secondary);
            line-height: 1.25;
            margin-top: 2px;
        }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 0.85rem 0.85rem 1rem 0.85rem;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .menu-header {
            font-size: 0.78rem;
            font-weight: 800;
            color: var(--text-muted);
            padding: 1rem 0.75rem 0.4rem 0.75rem;
            letter-spacing: 0;
        }

        .menu-header:first-child {
            padding-top: 0.25rem;
        }

        .menu-item {
            margin-bottom: 4px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-height: 44px;
            padding: 0.58rem 0.85rem;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 600;
            border-radius: var(--radius-sm);
            position: relative;
            transition: background-color 0.16s ease, color 0.16s ease;
        }

        .menu-link:hover {
            color: var(--text-primary);
            background-color: #F1F5FB;
        }

        .menu-link:active {
            background-color: #E6EEF9;
        }

        .menu-link.active {
            color: var(--primary);
            background-color: var(--primary-light);
            font-weight: 800;
        }

        .menu-link.active::before {
            content: "";
            position: absolute;
            left: 0;
            top: 8px;
            bottom: 8px;
            width: 4px;
            border-radius: 0 4px 4px 0;
            background-color: var(--primary);
        }

        .menu-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        /* Sidebar User Profile Card Footer */
        .sidebar-footer {
            padding: 0.95rem 1rem;
            border-top: 1px solid var(--border);
            background-color: var(--surface-subtle);
        }

        .user-card-compact {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 0.6rem 0.75rem;
            box-shadow: 0 4px 12px rgba(11, 19, 36, 0.03);
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background-color: var(--primary-light);
            border: 1px solid var(--border-blue);
            color: var(--primary);
            font-weight: 800;
            font-size: 0.86rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .btn-logout-sidebar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid var(--crimson-border);
            background-color: var(--crimson-bg);
            color: var(--crimson-ink);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.16s ease, color 0.16s ease, border-color 0.16s ease;
            padding: 0;
            flex-shrink: 0;
        }

        .btn-logout-sidebar:hover {
            background-color: #FEE2E2;
            border-color: #F87171;
            color: #7F1D1D;
        }

        /* =========================================================
           MAIN CONTENT WRAPPER & TOPBAR
           ========================================================= */
        .app-main-wrapper {
            margin-left: var(--sidebar-width);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            min-width: 0;
        }

        .app-topbar {
            background-color: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
            padding: 0.75rem 1.85rem;
            min-height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .btn-toggle-sidebar {
            background: var(--surface);
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-sm);
            min-height: 44px;
            padding: 0.45rem 0.8rem;
            color: var(--text-primary);
            font-size: 0.88rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            transition: background-color 0.16s ease, border-color 0.16s ease;
        }

        .btn-toggle-sidebar:hover {
            background-color: var(--slate-bg);
            border-color: #94A3B8;
        }

        .topbar-breadcrumb {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 0.38rem;
            margin-bottom: 0.1rem;
        }

        .topbar-title {
            font-size: 1.14rem;
            font-weight: 800;
            color: var(--text-primary);
            margin: 0;
            letter-spacing: -0.02em;
            line-height: 1.25;
            overflow-wrap: break-word;
        }

        .topbar-date-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.48rem 0.9rem;
            border-radius: var(--radius-sm);
            background-color: var(--surface-subtle);
            border: 1px solid var(--border);
            color: var(--text-secondary);
            font-size: 0.84rem;
            font-weight: 700;
        }

        .btn-profile-trigger {
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            min-height: 44px;
            padding: 0.3rem 0.65rem 0.3rem 0.35rem;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            transition: background-color 0.16s ease, border-color 0.16s ease;
        }

        .btn-profile-trigger:hover {
            background-color: var(--surface-subtle);
            border-color: var(--border-strong);
        }

        .app-content {
            padding: 1.85rem;
            flex: 1;
            max-width: 1480px;
            width: 100%;
            margin: 0 auto;
        }

        /* =========================================================
           ELEVATED SURFACES & DASHBOARD ARCHITECTURE (SOFT SHADOWS)
           ========================================================= */
        .card-custom,
        .workspace-panel {
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-card);
        }

        .card-header-clean,
        .workspace-panel-head {
            background-color: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 1.1rem 1.35rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.85rem;
            flex-wrap: wrap;
        }

        .workspace-panel-title {
            font-size: 1.02rem;
            font-weight: 800;
            color: var(--text-primary);
            margin: 0;
            letter-spacing: -0.015em;
        }

        .workspace-panel-sub {
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--text-muted);
            margin: 0.15rem 0 0 0;
        }

        .panel-link-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            padding: 0.38rem 0.85rem;
            border-radius: 9px;
            background-color: var(--surface-subtle);
            border: 1px solid var(--border);
            color: var(--primary);
            font-size: 0.84rem;
            font-weight: 700;
            text-decoration: none;
            transition: background-color 0.16s ease, border-color 0.16s ease, color 0.16s ease;
        }

        .panel-link-btn:hover {
            background-color: var(--primary-light);
            border-color: var(--border-blue);
            color: var(--primary-dark);
        }

        /* Executive / Role Header Band (No Eyebrow Pill, No Pulsing Dot) */
        .dash-header,
        .welcome-banner {
            background: radial-gradient(circle at 100% 0%, #EAF2FF 0%, #FFFFFF 58%);
            border: 1px solid #DCE7F7;
            border-radius: var(--radius-lg);
            padding: 1.55rem 1.75rem;
            margin-bottom: 1.35rem;
            box-shadow: var(--shadow-card);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.25rem;
            flex-wrap: wrap;
        }

        .dash-greeting {
            font-size: clamp(1.3rem, 1.9vw, 1.58rem);
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: -0.025em;
            line-height: 1.25;
            margin: 0 0 0.35rem 0;
            overflow-wrap: break-word;
        }

        .dash-subtitle {
            font-size: 0.95rem;
            font-weight: 500;
            color: var(--text-secondary);
            margin: 0;
            max-width: 64ch;
            line-height: 1.55;
        }

        /* Actionable Priority Strip (Only when real attention items exist) */
        .dash-alert-strip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            padding: 0.95rem 1.25rem;
            border-radius: var(--radius);
            margin-bottom: 1.35rem;
            background-color: var(--amber-bg);
            border: 1px solid var(--amber-border);
            color: var(--amber-ink);
            box-shadow: 0 6px 18px rgba(180, 83, 9, 0.06);
        }

        .dash-alert-strip.is-danger {
            background-color: var(--crimson-bg);
            border-color: var(--crimson-border);
            color: var(--crimson-ink);
            box-shadow: 0 6px 18px rgba(153, 27, 27, 0.06);
        }

        /* Featured Inventory Spotlight Card (Admin Primary Focal Point) */
        .inventory-spotlight {
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.4rem 1.5rem;
            height: 100%;
            box-shadow: var(--shadow-card);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 1rem;
        }

        .spotlight-title {
            font-size: 0.9rem;
            font-weight: 800;
            color: var(--text-secondary);
            margin: 0;
        }

        .spotlight-figure {
            font-size: 2.15rem;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: -0.03em;
            line-height: 1.1;
            font-variant-numeric: tabular-nums;
        }

        .spotlight-figure span {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text-muted);
            letter-spacing: 0;
        }

        .stock-meter-track {
            width: 100%;
            height: 12px;
            border-radius: 999px;
            background-color: #E2E8F0;
            overflow: hidden;
            border: 1px solid #CBD5E1;
        }

        .stock-meter-fill {
            height: 100%;
            border-radius: 999px;
            background-color: var(--primary);
        }

        /* Connected Multi-Column Metric Ledger (Replaces 4 Generic Copy-Paste Boxes) */
        .metric-ledger {
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-card);
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            height: auto;
            overflow: hidden;
        }

        .metric-ledger.fill-row {
            height: 100%;
        }

        .metric-ledger.cols-4 {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .metric-cell {
            padding: 1.2rem 1.3rem;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            gap: 0.45rem;
            min-width: 0;
            overflow: hidden;
            border-right: 1px solid var(--border);
            text-decoration: none;
            color: inherit;
            transition: background-color 0.16s ease;
        }

        .metric-cell:last-child {
            border-right: none;
        }

        a.metric-cell:hover {
            background-color: var(--surface-subtle);
            color: inherit;
        }

        .metric-cell-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            min-width: 0;
        }

        .metric-label {
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--text-secondary);
            min-width: 0;
            overflow-wrap: break-word;
        }

        .metric-icon-chip {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .metric-value {
            font-size: clamp(1.55rem, 2vw, 1.9rem);
            font-weight: 800;
            line-height: 1.15;
            color: var(--text-primary);
            letter-spacing: -0.03em;
            font-variant-numeric: tabular-nums;
            overflow-wrap: anywhere;
        }

        .metric-value.is-currency {
            font-size: clamp(1.08rem, 1.35vw, 1.35rem);
            font-family: var(--font-mono);
            letter-spacing: -0.02em;
            overflow-wrap: anywhere;
        }

        .metric-note {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-muted);
            line-height: 1.4;
            margin-top: auto;
        }

        /* Legacy .stat-card compatibility for any other views */
        .stat-card {
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.3rem;
            height: 100%;
            box-shadow: var(--shadow-card);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-card-hover);
        }

        .stat-label {
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--text-secondary);
            margin-bottom: 0.35rem;
            display: block;
        }

        .stat-value {
            font-size: 1.95rem;
            font-weight: 800;
            line-height: 1.12;
            margin: 0.25rem 0;
            color: var(--text-primary);
            letter-spacing: -0.025em;
            font-variant-numeric: tabular-nums;
        }

        .stat-desc {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 0.35rem;
            margin-top: 0.35rem;
        }

        .stat-icon-wrapper {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* =========================================================
           HIGH-LEGIBILITY TABLES, THUMBNAILS & TIMELINE
           ========================================================= */
        .table-clean {
            width: 100%;
            margin-bottom: 0;
            border-collapse: collapse;
            font-size: 0.92rem;
        }

        .table-clean th {
            background-color: var(--surface-subtle);
            color: var(--text-secondary);
            font-size: 0.84rem;
            font-weight: 800;
            padding: 0.9rem 1.25rem;
            border-bottom: 1.5px solid var(--border);
            border-top: none;
            white-space: nowrap;
            letter-spacing: 0;
        }

        .table-clean td {
            padding: 0.98rem 1.25rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--border);
            color: var(--text-primary);
            font-weight: 600;
            line-height: 1.45;
        }

        .table-clean tbody tr:last-child td {
            border-bottom: none;
        }

        .table-clean tbody tr {
            transition: background-color 0.14s ease;
        }

        .table-clean tbody tr:hover {
            background-color: #F8FBFF;
        }

        .item-thumb {
            width: 50px;
            height: 50px;
            border-radius: 11px;
            object-fit: cover;
            border: 1px solid var(--border);
            background-color: var(--slate-bg);
            flex-shrink: 0;
            transition: transform 0.2s ease;
        }

        .table-clean tbody tr:hover .item-thumb {
            transform: scale(1.04);
        }

        .item-thumb-lg {
            width: 62px;
            height: 62px;
            border-radius: 12px;
            object-fit: cover;
            border: 1px solid var(--border);
            background-color: var(--slate-bg);
            flex-shrink: 0;
        }

        .table-primary-text {
            font-size: 0.95rem;
            font-weight: 800;
            color: var(--text-primary);
            line-height: 1.3;
        }

        .table-secondary-text {
            font-size: 0.83rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-top: 0.18rem;
        }

        .user-avatar-sm {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background-color: var(--primary-light);
            color: var(--primary);
            border: 1px solid var(--border-blue);
            font-weight: 800;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Clean Audit & History List */
        .activity-feed {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .activity-row {
            padding: 1rem 1.35rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: flex-start;
            gap: 0.9rem;
            transition: background-color 0.14s ease;
        }

        .activity-row:last-child {
            border-bottom: none;
        }

        .activity-row:hover {
            background-color: var(--surface-subtle);
        }

        .activity-desc {
            font-size: 0.89rem;
            font-weight: 600;
            color: var(--text-secondary);
            line-height: 1.5;
            margin: 0.2rem 0 0.45rem 0;
        }

        .activity-tag {
            display: inline-flex;
            align-items: center;
            padding: 0.18rem 0.58rem;
            border-radius: 6px;
            font-family: var(--font-mono);
            font-size: 0.74rem;
            font-weight: 700;
            background-color: var(--slate-bg);
            color: var(--slate-ink);
            border: 1px solid var(--slate-border);
        }

        /* Honest, Actionable Empty State */
        .empty-state-box {
            padding: 2.6rem 1.5rem;
            text-align: center;
        }

        .empty-state-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background-color: var(--surface-subtle);
            border: 1px solid var(--border);
            color: var(--primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.85rem;
        }

        .empty-state-title {
            font-size: 0.98rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .empty-state-desc {
            font-size: 0.88rem;
            font-weight: 500;
            color: var(--text-muted);
            max-width: 40ch;
            margin: 0 auto 1rem auto;
        }

        /* =========================================================
           HIGH-CONTRAST SEMANTIC STATUS BADGES (NO PULSING GLOW)
           ========================================================= */
        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            display: inline-block;
            flex-shrink: 0;
        }

        .badge-pill-soft {
            padding: 0.3rem 0.72rem;
            border-radius: 8px;
            font-size: 0.78rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            white-space: nowrap;
            border: 1px solid var(--slate-border);
            background: var(--slate-bg);
            color: var(--slate-ink);
        }

        .badge-role-admin { background-color: var(--crimson-bg); color: var(--crimson-ink); border-color: var(--crimson-border); }
        .badge-role-petugas { background-color: var(--amber-bg); color: var(--amber-ink); border-color: var(--amber-border); }
        .badge-role-peminjam { background-color: var(--primary-light); color: var(--primary); border-color: var(--border-blue); }

        .badge-status-pending { background-color: var(--amber-bg); color: var(--amber-ink); border-color: var(--amber-border); }
        .badge-status-disetujui { background-color: var(--emerald-bg); color: var(--emerald-ink); border-color: var(--emerald-border); }
        .badge-status-ditolak { background-color: var(--crimson-bg); color: var(--crimson-ink); border-color: var(--crimson-border); }
        .badge-status-dikembalikan { background-color: var(--slate-bg); color: var(--slate-ink); border-color: var(--slate-border); }

        /* =========================================================
           BUTTONS & FORM CONTROLS (>= 44PX TAP COMFORT)
           ========================================================= */
        .btn-primary-action {
            background-color: var(--primary);
            border: 1px solid var(--primary);
            color: #FFFFFF;
            font-weight: 700;
            font-size: 0.88rem;
            min-height: 44px;
            padding: 0.55rem 1.1rem;
            border-radius: var(--radius-sm);
            display: inline-flex;
            align-items: center;
            gap: 0.48rem;
            transition: background-color 0.16s ease, border-color 0.16s ease, transform 0.16s ease, box-shadow 0.16s ease;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(29, 78, 216, 0.2);
        }

        .btn-primary-action:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(29, 78, 216, 0.26);
        }

        .btn-primary-action:active {
            transform: translateY(0);
        }

        .btn-outline-action {
            background-color: var(--surface);
            border: 1px solid var(--border-strong);
            color: var(--text-primary);
            font-weight: 700;
            font-size: 0.88rem;
            min-height: 44px;
            padding: 0.55rem 1.1rem;
            border-radius: var(--radius-sm);
            display: inline-flex;
            align-items: center;
            gap: 0.48rem;
            transition: background-color 0.16s ease, border-color 0.16s ease, color 0.16s ease;
            text-decoration: none;
        }

        .btn-outline-action:hover {
            background-color: var(--slate-bg);
            color: var(--text-primary);
            border-color: #94A3B8;
        }

        .btn-approve-row {
            background-color: #059669;
            border: 1px solid #047857;
            color: #FFFFFF;
            font-weight: 700;
            font-size: 0.83rem;
            min-height: 38px;
            padding: 0.4rem 0.85rem;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            text-decoration: none;
            transition: background-color 0.16s ease, transform 0.16s ease;
        }

        .btn-approve-row:hover {
            background-color: #047857;
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        .btn-table-action {
            background-color: var(--surface);
            border: 1px solid var(--border-strong);
            color: var(--text-primary);
            font-weight: 700;
            font-size: 0.83rem;
            min-height: 38px;
            padding: 0.4rem 0.85rem;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            text-decoration: none;
            transition: background-color 0.16s ease, border-color 0.16s ease, color 0.16s ease;
        }

        .btn-table-action:hover {
            background-color: var(--primary-light);
            border-color: var(--border-blue);
            color: var(--primary);
        }

        .form-control, .form-select {
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-sm);
            font-size: 0.92rem;
            font-weight: 500;
            min-height: 44px;
            padding: 0.55rem 0.9rem;
            color: var(--text-primary);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.14);
        }

        /* Fractional Utility Shims & Sub-page Action Icon Polish */
        .p-1\.5 { padding: 0.38rem !important; }
        .px-2\.5 { padding-left: 0.65rem !important; padding-right: 0.65rem !important; }
        .py-1\.5 { padding-top: 0.38rem !important; padding-bottom: 0.38rem !important; }
        .py-2\.5 { padding-top: 0.65rem !important; padding-bottom: 0.65rem !important; }
        .gap-1\.5 { gap: 0.38rem !important; }
        .gap-2\.5 { gap: 0.65rem !important; }

        .table-clean td .btn-sm.btn-light {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            border: 1px solid #DCE5F2 !important;
            background-color: var(--surface);
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .table-clean td .btn-sm.btn-light:hover {
            background-color: var(--primary-light);
            border-color: var(--border-blue) !important;
        }

        .table-clean td .btn-sm.btn-light.text-danger:hover {
            background-color: var(--crimson-bg);
            border-color: var(--crimson-border) !important;
        }

        /* Clean Indonesian SaaS Pagination & Global SVG Guard */
        nav[role="navigation"] svg,
        svg.w-5,
        svg.h-5 {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .saas-pagination {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        .saas-page-summary {
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .saas-page-summary strong {
            font-weight: 800;
            color: var(--text-primary);
            font-family: var(--font-mono);
        }

        .saas-page-list {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.38rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .saas-page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            min-width: 40px;
            height: 40px;
            padding: 0 0.8rem;
            border-radius: 9px;
            border: 1px solid #DCE5F2;
            background-color: var(--surface);
            color: var(--text-primary);
            font-size: 0.86rem;
            font-weight: 700;
            text-decoration: none;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        a.saas-page-link:hover {
            background-color: var(--primary-light);
            border-color: var(--border-blue);
            color: var(--primary);
        }

        .saas-page-item.is-active .saas-page-link {
            background-color: var(--primary);
            border-color: var(--primary);
            color: #FFFFFF;
            box-shadow: 0 2px 8px rgba(29, 78, 216, 0.22);
        }

        .saas-page-item.is-disabled .saas-page-link {
            background-color: var(--surface-subtle);
            border-color: var(--border);
            color: #94A3B8;
            cursor: not-allowed;
        }

        /* Floating Toast Notifications */
        .toast-floating-container {
            position: fixed;
            top: 1.15rem;
            right: 1.15rem;
            z-index: 9999;
            max-width: 400px;
            width: calc(100% - 2.3rem);
        }

        .toast-card {
            background: var(--surface);
            border-radius: 12px;
            border: 1px solid var(--border);
            padding: 0.95rem 1.05rem;
            display: flex;
            align-items: flex-start;
            gap: 0.8rem;
            margin-bottom: 0.6rem;
            box-shadow: 0 12px 30px rgba(11, 19, 36, 0.1);
        }

        .toast-card.border-success {
            border-left: 4px solid #059669 !important;
        }

        .toast-card.border-danger {
            border-left: 4px solid #DC2626 !important;
        }

        /* Footer */
        .app-footer {
            background-color: var(--surface);
            border-top: 1px solid var(--border);
            padding: 0.95rem 1.85rem;
            font-size: 0.84rem;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        /* Subtle Entrance Motion (Respecting Reduced Motion) */
        @media (prefers-reduced-motion: no-preference) {
            @keyframes panelEnter {
                from {
                    opacity: 0;
                    transform: translateY(10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .dash-header,
            .welcome-banner,
            .inventory-spotlight,
            .metric-ledger,
            .workspace-panel,
            .card-custom {
                animation: panelEnter 0.36s cubic-bezier(0.22, 1, 0.36, 1) both;
            }
        }

        /* =========================================================
           RESPONSIVE BREAKPOINTS (TABLET & PHONE REFLOW)
           ========================================================= */
        @media (max-width: 1199.98px) {
            .metric-ledger.fill-row {
                height: auto;
            }
            .metric-ledger.cols-4 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .metric-ledger.cols-4 .metric-cell:nth-child(2) {
                border-right: none;
            }
            .metric-ledger.cols-4 .metric-cell:nth-child(1),
            .metric-ledger.cols-4 .metric-cell:nth-child(2) {
                border-bottom: 1px solid var(--border);
            }
        }

        @media (max-width: 991.98px) {
            .app-sidebar {
                transform: translateX(-100%);
                box-shadow: none;
            }
            .app-sidebar.show {
                transform: translateX(0);
                box-shadow: 0 18px 42px rgba(11, 19, 36, 0.22);
            }
            .app-main-wrapper {
                margin-left: 0;
            }
            .app-topbar {
                padding: 0.7rem 1.15rem;
            }
            .app-content {
                padding: 1.2rem 1.15rem;
            }
            .metric-ledger {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 767.98px) {
            .dash-header,
            .welcome-banner {
                padding: 1.25rem;
            }
            .metric-ledger,
            .metric-ledger.cols-4 {
                grid-template-columns: 1fr;
            }
            .metric-cell {
                border-right: none !important;
                border-bottom: 1px solid var(--border);
                padding: 1.1rem 1.2rem;
            }
            .metric-cell:last-child {
                border-bottom: none;
            }
            .table-clean th,
            .table-clean td {
                padding: 0.85rem 1rem;
            }
            .btn-approve-row,
            .btn-table-action {
                min-height: 44px;
                padding: 0.5rem 0.9rem;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <a href="#mainContent" class="skip-link">Langsung ke konten utama</a>

    @php
        $user = Auth::user();
        $role = $user->role ?? 'guest';
        $roleLabel = match($role) {
            'admin' => 'Administrator',
            'petugas' => 'Petugas Sarpras',
            'peminjam' => 'Siswa / Guru',
            default => ucfirst($role),
        };
        $initials = collect(explode(' ', trim($user->nama_lengkap ?? 'U')))
            ->filter()
            ->take(2)
            ->map(fn($w) => strtoupper(substr($w, 0, 1)))
            ->join('') ?: 'U';
    @endphp

    <!-- Floating Toasts -->
    <div class="toast-floating-container" role="status" aria-live="polite">
        @if (session('success'))
            <div class="toast-card border-success" id="toastSuccess">
                <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="background-color: #ECFDF5; color: #065F46; width: 34px; height: 34px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" fill="currentColor" fill-opacity="0.18"/>
                        <path d="M8.5 12.5L10.8 14.8L15.5 9.8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-bold text-dark" style="font-size: 0.9rem;">Berhasil Disimpan</div>
                    <div class="text-secondary" style="font-size: 0.85rem;">{{ session('success') }}</div>
                </div>
                <button type="button" class="btn-close" aria-label="Tutup notifikasi" onclick="document.getElementById('toastSuccess').remove()"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="toast-card border-danger" id="toastError">
                <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="background-color: #FEF2F2; color: #991B1B; width: 34px; height: 34px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 4L21 19.5H3L12 4Z" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                        <path d="M12 10V14M12 17H12.01" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-bold" style="color: #991B1B; font-size: 0.9rem;">Perhatian</div>
                    <div class="text-secondary" style="font-size: 0.85rem;">{{ session('error') }}</div>
                </div>
                <button type="button" class="btn-close" aria-label="Tutup peringatan" onclick="document.getElementById('toastError').remove()"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="toast-card border-danger" id="toastValidation">
                <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="background-color: #FEF2F2; color: #991B1B; width: 34px; height: 34px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2"/>
                        <path d="M12 8V12.5M12 15.8H12.01" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-bold" style="color: #991B1B; font-size: 0.9rem;">Mohon Periksa Kembali Input Anda</div>
                    <ul class="mb-0 ps-3 text-secondary mt-1" style="font-size: 0.84rem;">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="btn-close" aria-label="Tutup daftar kesalahan" onclick="document.getElementById('toastValidation').remove()"></button>
            </div>
        @endif
    </div>

    <!-- Mobile Backdrop Overlay -->
    <div class="sidebar-backdrop d-lg-none" id="sidebarBackdrop" aria-hidden="true"></div>

    <!-- Navigation Sidebar -->
    <aside class="app-sidebar" id="appSidebar" aria-label="Bilah Samping Aplikasi">
        <div class="d-flex flex-column flex-grow-1 overflow-hidden">
            <!-- Brand Header -->
            <a href="{{ route($role . '.dashboard') }}" class="sidebar-brand">
                <img src="{{ asset('images/logo-sarpras.svg') }}"
                     alt="Logo Peminjaman Alat SMK Telekomunikasi DU"
                     width="38"
                     height="38"
                     style="width: 38px; height: 38px; border-radius: 10px; flex-shrink: 0; box-shadow: 0 3px 10px rgba(29, 78, 216, 0.18);">
                <div class="min-w-0">
                    <div class="sidebar-brand-title text-truncate">Peminjaman Alat</div>
                    <div class="sidebar-brand-sub text-truncate">SMK Telekomunikasi DU</div>
                </div>
            </a>

            <!-- Navigation Links -->
            <nav class="sidebar-nav" aria-label="Navigasi Utama">
                <ul class="sidebar-menu">
                    @if ($role === 'admin')
                        <li class="menu-header">Menu Utama</li>
                        <li class="menu-item">
                            <a href="{{ route('admin.dashboard') }}" class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                                <svg class="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="3" y="3" width="8" height="9" rx="2.2" fill="currentColor" fill-opacity="0.18" stroke="currentColor" stroke-width="2"/>
                                    <rect x="13" y="3" width="8" height="5" rx="2" stroke="currentColor" stroke-width="2"/>
                                    <rect x="13" y="10" width="8" height="11" rx="2.2" fill="currentColor" fill-opacity="0.18" stroke="currentColor" stroke-width="2"/>
                                    <rect x="3" y="14" width="8" height="7" rx="2" stroke="currentColor" stroke-width="2"/>
                                </svg>
                                <span>Dashboard Utama</span>
                            </a>
                        </li>

                        <li class="menu-header">Master Data</li>
                        <li class="menu-item">
                            <a href="{{ route('admin.alat.index') }}" class="menu-link {{ request()->routeIs('admin.alat.*') ? 'active' : '' }}" @if(request()->routeIs('admin.alat.*')) aria-current="page" @endif>
                                <svg class="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 3L20 7.5V16.5L12 21L4 16.5V7.5L12 3Z" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                    <path d="M4 7.5L12 12L20 7.5M12 12V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span>Inventaris Alat</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="{{ route('admin.kategori.index') }}" class="menu-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}" @if(request()->routeIs('admin.kategori.*')) aria-current="page" @endif>
                                <svg class="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M3.5 6.5C3.5 5.4 4.4 4.5 5.5 4.5H9.6L11.6 6.8H18.5C19.6 6.8 20.5 7.7 20.5 8.8V17.5C20.5 18.6 19.6 19.5 18.5 19.5H5.5C4.4 19.5 3.5 18.6 3.5 17.5V6.5Z" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                    <path d="M8 13H16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                                <span>Kategori Alat</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="{{ route('admin.users.index') }}" class="menu-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" @if(request()->routeIs('admin.users.*')) aria-current="page" @endif>
                                <svg class="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle cx="9.5" cy="8" r="3.5" fill="currentColor" fill-opacity="0.18" stroke="currentColor" stroke-width="2"/>
                                    <path d="M3.5 19.5C3.5 16.4 6.1 14 9.5 14C12.9 14 15.5 16.4 15.5 19.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    <path d="M16 7.5C17.7 7.9 19 9.4 19 11.2M17.2 14.6C19.2 15.3 20.5 17.1 20.5 19.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                                <span>Hak Akses Pengguna</span>
                            </a>
                        </li>

                        <li class="menu-header">Sirkulasi Peminjaman</li>
                        <li class="menu-item">
                            <a href="{{ route('admin.peminjaman.index') }}" class="menu-link {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}" @if(request()->routeIs('admin.peminjaman.*')) aria-current="page" @endif>
                                <svg class="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="4" y="4" width="16" height="17" rx="2.5" fill="currentColor" fill-opacity="0.15" stroke="currentColor" stroke-width="2"/>
                                    <path d="M8 2.5V5.5M16 2.5V5.5M4 9H20M8 13.5H13M8 17H11.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                                <span>Data Peminjaman</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="{{ route('admin.pengembalian.index') }}" class="menu-link {{ request()->routeIs('admin.pengembalian.*') ? 'active' : '' }}" @if(request()->routeIs('admin.pengembalian.*')) aria-current="page" @endif>
                                <svg class="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M4.5 12C4.5 7.86 7.86 4.5 12 4.5C15.1 4.5 17.76 6.38 18.9 9.06" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    <path d="M19.5 12C19.5 16.14 16.14 19.5 12 19.5C8.9 19.5 6.24 17.62 5.1 14.94" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    <path d="M15.5 9.2H19.3V5.4M8.5 14.8H4.7V18.6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span>Pengembalian & Denda</span>
                            </a>
                        </li>

                        <li class="menu-header">Laporan & Riwayat</li>
                        <li class="menu-item">
                            <a href="{{ route('admin.logs.index') }}" class="menu-link {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}" @if(request()->routeIs('admin.logs.*')) aria-current="page" @endif>
                                <svg class="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle cx="12" cy="12" r="8.5" fill="currentColor" fill-opacity="0.15" stroke="currentColor" stroke-width="2"/>
                                    <path d="M12 7.5V12L15 14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span>Riwayat Aktivitas</span>
                            </a>
                        </li>

                    @elseif ($role === 'petugas')
                        <li class="menu-header">Menu Utama</li>
                        <li class="menu-item">
                            <a href="{{ route('petugas.dashboard') }}" class="menu-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}" @if(request()->routeIs('petugas.dashboard')) aria-current="page" @endif>
                                <svg class="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="3" y="3" width="8" height="9" rx="2.2" fill="currentColor" fill-opacity="0.18" stroke="currentColor" stroke-width="2"/>
                                    <rect x="13" y="3" width="8" height="5" rx="2" stroke="currentColor" stroke-width="2"/>
                                    <rect x="13" y="10" width="8" height="11" rx="2.2" fill="currentColor" fill-opacity="0.18" stroke="currentColor" stroke-width="2"/>
                                    <rect x="3" y="14" width="8" height="7" rx="2" stroke="currentColor" stroke-width="2"/>
                                </svg>
                                <span>Dashboard Utama</span>
                            </a>
                        </li>

                        <li class="menu-header">Sirkulasi Peminjaman</li>
                        <li class="menu-item">
                            <a href="{{ route('petugas.persetujuan.index') }}" class="menu-link {{ request()->routeIs('petugas.persetujuan.*') ? 'active' : '' }}" @if(request()->routeIs('petugas.persetujuan.*')) aria-current="page" @endif>
                                <svg class="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="5" y="4" width="14" height="17" rx="2.5" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2"/>
                                    <path d="M9 4.5H15M9 12.5L11.2 14.7L15.2 10.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span>Persetujuan Pinjam</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="{{ route('petugas.pengembalian.index') }}" class="menu-link {{ request()->routeIs('petugas.pengembalian.*') ? 'active' : '' }}" @if(request()->routeIs('petugas.pengembalian.*')) aria-current="page" @endif>
                                <svg class="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M4.5 12C4.5 7.86 7.86 4.5 12 4.5C15.1 4.5 17.76 6.38 18.9 9.06" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    <path d="M19.5 12C19.5 16.14 16.14 19.5 12 19.5C8.9 19.5 6.24 17.62 5.1 14.94" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    <path d="M15.5 9.2H19.3V5.4M8.5 14.8H4.7V18.6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span>Pengembalian & Denda</span>
                            </a>
                        </li>

                        <li class="menu-header">Laporan Resmi</li>
                        <li class="menu-item">
                            <a href="{{ route('petugas.laporan.index') }}" class="menu-link {{ request()->routeIs('petugas.laporan.*') ? 'active' : '' }}" @if(request()->routeIs('petugas.laporan.*')) aria-current="page" @endif>
                                <svg class="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M7 8V4.5H17V8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <rect x="4" y="8" width="16" height="8.5" rx="2" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2"/>
                                    <rect x="7.5" y="14" width="9" height="6" rx="1" fill="#FFFFFF" stroke="currentColor" stroke-width="2"/>
                                </svg>
                                <span>Cetak Laporan</span>
                            </a>
                        </li>

                    @elseif ($role === 'peminjam')
                        <li class="menu-header">Menu Utama</li>
                        <li class="menu-item">
                            <a href="{{ route('peminjam.dashboard') }}" class="menu-link {{ request()->routeIs('peminjam.dashboard') ? 'active' : '' }}" @if(request()->routeIs('peminjam.dashboard')) aria-current="page" @endif>
                                <svg class="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="3" y="3" width="8" height="9" rx="2.2" fill="currentColor" fill-opacity="0.18" stroke="currentColor" stroke-width="2"/>
                                    <rect x="13" y="3" width="8" height="5" rx="2" stroke="currentColor" stroke-width="2"/>
                                    <rect x="13" y="10" width="8" height="11" rx="2.2" fill="currentColor" fill-opacity="0.18" stroke="currentColor" stroke-width="2"/>
                                    <rect x="3" y="14" width="8" height="7" rx="2" stroke="currentColor" stroke-width="2"/>
                                </svg>
                                <span>Dashboard Utama</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="{{ route('peminjam.alat.index') }}" class="menu-link {{ request()->routeIs('peminjam.alat.*') ? 'active' : '' }}" @if(request()->routeIs('peminjam.alat.*')) aria-current="page" @endif>
                                <svg class="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle cx="11" cy="11" r="6.5" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2"/>
                                    <path d="M16 16L20.5 20.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                                </svg>
                                <span>Katalog Alat Sekolah</span>
                            </a>
                        </li>

                        <li class="menu-header">Sirkulasi Peminjaman</li>
                        <li class="menu-item">
                            <a href="{{ route('peminjam.pinjam.create') }}" class="menu-link {{ request()->routeIs('peminjam.pinjam.create') ? 'active' : '' }}" @if(request()->routeIs('peminjam.pinjam.create')) aria-current="page" @endif>
                                <svg class="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle cx="12" cy="12" r="8.5" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2"/>
                                    <path d="M12 8.5V15.5M8.5 12H15.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                                </svg>
                                <span>Ajukan Peminjaman</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="{{ route('peminjam.kembali.index') }}" class="menu-link {{ request()->routeIs('peminjam.kembali.*') ? 'active' : '' }}" @if(request()->routeIs('peminjam.kembali.*')) aria-current="page" @endif>
                                <svg class="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 3L20 7.5V16.5L12 21L4 16.5V7.5L12 3Z" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                    <path d="M8.8 12.2L11 14.4L15.4 9.8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span>Barang Dipinjam</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="{{ route('peminjam.pinjam.index') }}" class="menu-link {{ request()->routeIs('peminjam.pinjam.index') ? 'active' : '' }}" @if(request()->routeIs('peminjam.pinjam.index')) aria-current="page" @endif>
                                <svg class="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle cx="12" cy="12" r="8.5" fill="currentColor" fill-opacity="0.15" stroke="currentColor" stroke-width="2"/>
                                    <path d="M12 7.5V12L15 14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span>Riwayat Peminjaman</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>

        <!-- Sidebar User Profile Card Footer -->
        <div class="sidebar-footer">
            <div class="user-card-compact">
                <div class="d-flex align-items-center gap-2 overflow-hidden">
                    <div class="user-avatar" aria-hidden="true">
                        {{ $initials }}
                    </div>
                    <div class="overflow-hidden">
                        <div class="fw-bold text-dark text-truncate" style="font-size: 0.86rem; line-height: 1.25;">
                            {{ $user->nama_lengkap ?? 'Pengguna' }}
                        </div>
                        <div class="text-muted fw-semibold text-truncate" style="font-size: 0.76rem;">
                            {{ $roleLabel }}
                        </div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn-logout-sidebar" aria-label="Keluar dari sistem" title="Keluar dari Sistem">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M10 5H6.5C5.4 5 4.5 5.9 4.5 7V17C4.5 18.1 5.4 19 6.5 19H10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M14.5 16L19.5 12L14.5 8M19 12H9.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="app-main-wrapper">
        <!-- Topbar -->
        <header class="app-topbar">
            <div class="d-flex align-items-center gap-3 min-w-0">
                <button class="btn-toggle-sidebar d-lg-none" type="button" id="sidebarToggle" aria-expanded="false" aria-controls="appSidebar">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 7H20M4 12H20M4 17H14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                    <span>Menu</span>
                </button>

                <div class="min-w-0">
                    <div class="topbar-breadcrumb">
                        <span>Portal Sarpras</span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span class="text-primary fw-bold text-truncate">@yield('title', 'Dashboard Utama')</span>
                    </div>
                    <h1 class="topbar-title text-truncate">@yield('title', 'Dashboard Utama')</h1>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 gap-md-3 flex-shrink-0">
                <!-- Today's Date Chip -->
                <div class="d-none d-md-inline-flex topbar-date-chip">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" class="text-primary" aria-hidden="true">
                        <rect x="3.5" y="4.5" width="17" height="16" rx="2.5" fill="currentColor" fill-opacity="0.15" stroke="currentColor" stroke-width="2"/>
                        <path d="M8 2.8V6M16 2.8V6M3.5 9.5H20.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d M Y') }}</span>
                </div>

                <!-- Quick Action Button by Role -->
                @if ($role === 'peminjam')
                    <a href="{{ route('peminjam.pinjam.create') }}" class="btn-primary-action d-none d-sm-inline-flex py-2 px-3" style="font-size: 0.84rem; min-height: 40px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
                        </svg>
                        <span>Pinjam Alat</span>
                    </a>
                @elseif ($role === 'admin')
                    <a href="{{ route('admin.alat.create') }}" class="btn-primary-action d-none d-sm-inline-flex py-2 px-3" style="font-size: 0.84rem; min-height: 40px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
                        </svg>
                        <span>Tambah Alat</span>
                    </a>
                @elseif ($role === 'petugas')
                    <a href="{{ route('petugas.persetujuan.index') }}" class="btn-primary-action d-none d-sm-inline-flex py-2 px-3" style="font-size: 0.84rem; min-height: 40px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M5 12.5L9.5 17L19 7.5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Cek Pengajuan</span>
                    </a>
                @endif

                <!-- Profile Dropdown -->
                <div class="dropdown">
                    <button class="btn-profile-trigger" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun {{ $user->nama_lengkap ?? 'Pengguna' }}">
                        <div class="user-avatar" style="width: 34px; height: 34px; font-size: 0.8rem;" aria-hidden="true">
                            {{ $initials }}
                        </div>
                        <div class="d-none d-sm-block text-start">
                            <div class="fw-bold text-dark" style="font-size: 0.84rem; line-height: 1.2;">{{ $user->nama_lengkap ?? 'Pengguna' }}</div>
                            <div class="text-muted fw-semibold" style="font-size: 0.73rem; line-height: 1.2;">{{ $roleLabel }}</div>
                        </div>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" class="text-secondary" aria-hidden="true">
                            <path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border py-2" style="border-radius: 13px; min-width: 230px; box-shadow: 0 14px 32px rgba(11, 19, 36, 0.1);">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-bold text-dark" style="font-size: 0.88rem;">{{ $user->nama_lengkap ?? '' }}</div>
                            <div class="text-muted fw-semibold" style="font-size: 0.78rem;">Akun {{ $user->username ?? '' }} ({{ $roleLabel }})</div>
                        </li>
                        <li>
                            <a href="{{ route('landing') }}" class="dropdown-item fw-semibold d-flex align-items-center gap-2 py-2" style="font-size: 0.86rem;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-primary" aria-hidden="true">
                                    <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="2"/>
                                    <path d="M3.8 12H20.2M12 3.8C14.3 6.2 15.5 9 15.5 12C15.5 15 14.3 17.8 12 20.2C9.7 17.8 8.5 15 8.5 12C8.5 9 9.7 6.2 12 3.8Z" stroke="currentColor" stroke-width="1.8"/>
                                </svg>
                                <span>Lihat Halaman Depan</span>
                            </a>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item fw-bold d-flex align-items-center gap-2 py-2" style="font-size: 0.86rem; color: #991B1B;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M10 5H6.5C5.4 5 4.5 5.9 4.5 7V17C4.5 18.1 5.4 19 6.5 19H10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        <path d="M14.5 16L19.5 12L14.5 8M19 12H9.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span>Keluar dari Sistem</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Main Workspace Content -->
        <main class="app-content" id="mainContent">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="app-footer fw-semibold">
            <div>Hak Cipta {{ date('Y') }} <strong>Peminjaman Alat SMK Telekomunikasi DU</strong></div>
            <div class="d-none d-sm-block">Unit Sarana dan Prasarana Sekolah</div>
        </footer>
    </div>

    <!-- Bootstrap 5.3 JS & Lucide (Deferred at end of body for CRUD sub-views) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        if (window.lucide) {
            lucide.createIcons();
        }

        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('appSidebar');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');

        function setSidebarOpen(isOpen, restoreFocus = false) {
            if (!sidebar || !sidebarToggle) return;
            sidebar.classList.toggle('show', isOpen);
            sidebarToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            if (sidebarBackdrop) {
                sidebarBackdrop.classList.toggle('show', isOpen);
            }
            if (!isOpen && restoreFocus) {
                sidebarToggle.focus();
            }
        }

        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', () => {
                const nextState = !sidebar.classList.contains('show');
                setSidebarOpen(nextState);
            });

            if (sidebarBackdrop) {
                sidebarBackdrop.addEventListener('click', () => setSidebarOpen(false, true));
            }

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && sidebar.classList.contains('show')) {
                    setSidebarOpen(false, true);
                }
            });
        }

        // Reusable Button Loading State on POST/DELETE Form Submissions
        document.querySelectorAll('form').forEach(form => {
            const method = (form.getAttribute('method') || 'GET').toUpperCase();
            if (method === 'POST') {
                form.addEventListener('submit', () => {
                    if (!form.checkValidity()) return;
                    const btn = form.querySelector('button[type="submit"]');
                    if (btn && !btn.dataset.loadingApplied) {
                        btn.dataset.loadingApplied = '1';
                        btn.style.pointerEvents = 'none';
                        btn.style.opacity = '0.82';
                        const spin = document.createElement('span');
                        spin.className = 'btn-spinner-sm';
                        spin.setAttribute('aria-hidden', 'true');
                        btn.prepend(spin);
                    }
                });
            }
        });

        // Auto-dismiss floating status toasts (respects validation errors which stay until dismissed)
        setTimeout(() => {
            ['toastSuccess', 'toastError'].forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.style.transition = 'opacity 0.35s ease';
                    el.style.opacity = '0';
                    setTimeout(() => el.remove(), 360);
                }
            });
        }, 5000);
    </script>
    @yield('scripts')
</body>
</html>
