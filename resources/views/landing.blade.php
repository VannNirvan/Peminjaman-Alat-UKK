<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Informasi Peminjaman Inventaris SMK Telekomunikasi DU untuk memantau stok peralatan sekolah, mengajukan peminjaman kelas maupun laboratorium, dan mencatat pengembalian secara transparan.">
    <title>Peminjaman Alat SMK Telekomunikasi DU</title>
    <script>document.documentElement.classList.add('js');</script>

    <!-- Transparent Favicon -->
    <link rel="icon" type="image/x-icon" href="data:image/x-icon;base64,AAABAAEAAQEAAAEAIAAwAAAAFgAAACgAAAABAAAAAQAAAAEAAAEAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAD///8AAAAAAA==">

    <!-- Google Fonts: Plus Jakarta Sans (editorial geometric clarity) & JetBrains Mono (inventory codes & numeric figures) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /*
         * Design Read: Modern Editorial SaaS & Education Technology portal for SMK Telekomunikasi DU
         * Audience: Students, teachers, sarpras officers, and school administrators
         * Visual Language: Organic layered royal-blue & crisp-white architecture with asymmetric editorial compositions and multi-layer SVG wave section dividers
         * Dials: ENERGY 2 / RHYTHM 3 / MOTION 2
         * Purpose Notes (R-31):
         * - Palette (R-01, R-29): Solid Royal Blue (#2563EB) primary action accent, Deep Navy (#0F172A) editorial headings, Soft Sky Blue (#EEF5FF / #DBEAFE) organic wave layers, White (#FFFFFF) content planes, Emerald (#059669 / #047857) verified availability status.
         * - Glassmorphism (R-10): Capped strictly at 2 elements: sticky navbar (.site-header) and hero verification callout (.hero-status-callout).
         * - Radius Hierarchy (R-11): 20px major panels/cards, 14-16px nested frames, 12px buttons and inputs, 8px subtle tags, 9999px reserved strictly for non-clickable status chips.
         * - Button Arrows (R-08): Directional arrow used only on portal-entry CTAs that cross into the authenticated workspace.
         */
        :root {
            --primary: #2563EB;
            --primary-hover: #1D4ED8;
            --primary-deep: #1E40AF;
            --primary-soft: #EFF6FF;
            --sky-tint: #EEF5FF;
            --sky-mid: #DBEAFE;
            --sky-border: #BFDBFE;

            --navy: #0F172A;
            --navy-soft: #1E293B;
            --text-body: #334155;
            --text-muted: #475569;

            --bg-canvas: #F8FAFC;
            --surface: #FFFFFF;
            --border: #E2E8F0;
            --border-soft: #E6EEF8;

            --emerald: #059669;
            --emerald-solid: #047857;
            --emerald-ink: #065F46;
            --emerald-bg: #ECFDF5;
            --emerald-border: #A7F3D0;

            --amber-solid: #B45309;
            --amber-ink: #92400E;
            --amber-bg: #FFFBEB;
            --amber-border: #FDE68A;

            --indigo-ink: #3730A3;
            --indigo-bg: #EEF2FF;
            --indigo-border: #C7D2FE;

            --danger-ink: #991B1B;
            --danger-bg: #FEF2F2;
            --danger-border: #FECACA;

            --radius-xs: 8px;
            --radius-sm: 12px;
            --radius-md: 16px;
            --radius-lg: 20px;
            --radius-xl: 24px;
            --radius-pill: 9999px;

            /* Selective elevation hierarchy (R-12): flat base surfaces, subtle lift on interactive cards, deeper elevation only on floating stats bridge */
            --shadow-xs: 0 2px 6px rgba(15, 23, 42, 0.035);
            --shadow-card: 0 10px 26px rgba(15, 23, 42, 0.045);
            --shadow-card-hover: 0 18px 38px rgba(37, 99, 235, 0.095);
            --shadow-bridge: 0 20px 48px rgba(15, 23, 42, 0.07);
            --shadow-btn: 0 8px 20px rgba(37, 99, 235, 0.2);

            --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            --font-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;

            --ease-out: cubic-bezier(0.22, 1, 0.36, 1);
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html {
            overflow-x: clip;
            scroll-behavior: smooth;
            scroll-padding-top: 88px;
        }

        body {
            margin: 0;
            overflow-x: clip;
            font-family: var(--font-sans);
            font-size: 1rem;
            font-weight: 500;
            line-height: 1.62;
            color: var(--navy);
            background-color: var(--surface);
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4 {
            margin: 0;
            font-family: var(--font-sans);
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -0.028em;
            overflow-wrap: break-word;
            min-width: 0;
        }

        p {
            margin: 0;
        }

        img {
            display: block;
            max-width: 100%;
            height: auto;
        }

        a[href],
        button:not(:disabled),
        select:not(:disabled),
        label[for],
        input[type="radio"]:not(:disabled),
        input[type="checkbox"]:not(:disabled),
        [role="tab"],
        [role="button"] {
            cursor: pointer;
        }

        button:disabled,
        input:disabled {
            cursor: not-allowed;
            opacity: 0.6;
        }

        :focus-visible {
            outline: 2.5px solid var(--primary);
            outline-offset: 2px;
        }

        .skip-link {
            position: fixed;
            top: -120px;
            left: 1rem;
            z-index: 1000;
            padding: 0.7rem 1.15rem;
            background-color: var(--primary);
            color: #FFFFFF;
            font-weight: 700;
            border-radius: var(--radius-sm);
            text-decoration: none;
            box-shadow: var(--shadow-btn);
        }

        .skip-link:focus {
            top: 1rem;
        }

        .container-xl {
            width: 100%;
            max-width: 1240px;
            margin-inline: auto;
            padding-inline: 1.5rem;
        }

        /* =========================================================
           ORGANIC WAVE SECTION DIVIDERS (STRUCTURAL TRANSITIONS)
           ========================================================= */
        .wave-transition {
            position: relative;
            width: 100%;
            overflow: hidden;
            line-height: 0;
            pointer-events: none;
            user-select: none;
        }

        .wave-transition svg {
            display: block;
            width: 100%;
            height: clamp(58px, 7.5vw, 118px);
        }

        .wave-transition.is-tall svg {
            height: clamp(72px, 9.5vw, 142px);
        }

        /* =========================================================
           1. REFINED STICKY EDITORIAL NAVBAR (REDUCED PILLS)
           ========================================================= */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 400;
            background-color: rgba(255, 255, 255, 0.84);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            transition: background-color 0.22s var(--ease-out), box-shadow 0.22s var(--ease-out), border-color 0.22s var(--ease-out);
        }

        .site-header.is-scrolled {
            background-color: rgba(255, 255, 255, 0.95);
            border-bottom-color: rgba(203, 213, 225, 0.9);
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.25rem;
            min-height: 76px;
        }

        .brand-lockup {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: var(--navy);
            flex-shrink: 0;
        }

        .brand-logo {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.18);
            flex-shrink: 0;
        }

        .brand-title {
            display: block;
            font-size: 1.02rem;
            font-weight: 800;
            line-height: 1.18;
            color: var(--navy);
            letter-spacing: -0.02em;
        }

        .brand-subtitle {
            display: block;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--primary);
            line-height: 1.2;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-link-editorial {
            position: relative;
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            padding: 0.45rem 0.85rem;
            border-radius: var(--radius-xs);
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-body);
            text-decoration: none;
            white-space: nowrap;
            transition: color 0.18s var(--ease-out), background-color 0.18s var(--ease-out);
        }

        .nav-link-editorial:hover {
            color: var(--navy);
            background-color: rgba(239, 246, 255, 0.75);
        }

        .nav-link-editorial::after {
            content: "";
            position: absolute;
            left: 0.85rem;
            right: 0.85rem;
            bottom: 6px;
            height: 2px;
            border-radius: 2px;
            background-color: var(--primary);
            transform: scaleX(0);
            transform-origin: left center;
            transition: transform 0.22s var(--ease-out);
        }

        .nav-link-editorial.is-active {
            color: var(--primary-deep);
            font-weight: 700;
        }

        .nav-link-editorial.is-active::after {
            transform: scaleX(1);
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            flex-shrink: 0;
        }

        .btn-icon-search {
            width: 44px;
            height: 44px;
            border-radius: 11px;
            border: 1px solid var(--border);
            background-color: var(--surface);
            color: var(--text-body);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.18s var(--ease-out), color 0.18s var(--ease-out), border-color 0.18s var(--ease-out);
        }

        .btn-icon-search:hover {
            background-color: var(--primary-soft);
            border-color: var(--sky-border);
            color: var(--primary);
        }

        .btn-icon-search:active {
            transform: scale(0.97);
        }

        /* Solid Crisp Button System (No Gradient Soup, Architectural 12px Radius) */
        .btn-editorial-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            min-height: 46px;
            padding: 0.65rem 1.3rem;
            border-radius: var(--radius-sm);
            background-color: var(--primary);
            color: #FFFFFF;
            border: 1px solid var(--primary);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.18), var(--shadow-btn);
            font-family: var(--font-sans);
            font-size: 0.92rem;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.18s var(--ease-out), border-color 0.18s var(--ease-out), transform 0.18s var(--ease-out), box-shadow 0.18s var(--ease-out);
        }

        .btn-editorial-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            transform: translateY(-1.5px);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 12px 24px rgba(37, 99, 235, 0.26);
            color: #FFFFFF;
        }

        .btn-editorial-primary:active {
            transform: translateY(0);
        }

        .btn-editorial-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            min-height: 46px;
            padding: 0.65rem 1.25rem;
            border-radius: var(--radius-sm);
            background-color: var(--surface);
            color: var(--navy);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-xs);
            font-family: var(--font-sans);
            font-size: 0.92rem;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.18s var(--ease-out), border-color 0.18s var(--ease-out), color 0.18s var(--ease-out), transform 0.18s var(--ease-out);
        }

        .btn-editorial-secondary:hover {
            background-color: var(--primary-soft);
            border-color: var(--sky-border);
            color: var(--primary-deep);
            transform: translateY(-1px);
        }

        .btn-editorial-secondary:active {
            transform: translateY(0);
        }

        .btn-mobile-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            min-height: 44px;
            padding: 0.45rem 0.85rem;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border);
            background-color: var(--surface);
            color: var(--navy);
            font-family: var(--font-sans);
            font-size: 0.88rem;
            font-weight: 700;
        }

        .mobile-drawer {
            display: none;
            background-color: var(--surface);
            border-top: 1px solid var(--border);
            padding: 0.9rem 1.5rem 1.25rem;
            box-shadow: 0 16px 32px rgba(15, 23, 42, 0.07);
        }

        .mobile-drawer.is-open {
            display: block;
        }

        .mobile-drawer-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 0.3rem;
        }

        .mobile-drawer-list a {
            display: flex;
            align-items: center;
            min-height: 46px;
            padding: 0.55rem 0.85rem;
            border-radius: var(--radius-xs);
            font-weight: 700;
            color: var(--navy);
            text-decoration: none;
        }

        .mobile-drawer-list a:hover {
            background-color: var(--primary-soft);
            color: var(--primary);
        }

        /* =========================================================
           2. ASYMMETRIC EDITORIAL HERO + FRAMELESS 3D SCENE + LAYERED WAVES
           ========================================================= */
        .hero-section {
            position: relative;
            padding-top: 2.85rem;
            background: linear-gradient(180deg, #EAF2FF 0%, #EEF5FF 58%, #F4F8FF 100%);
            overflow: hidden;
        }

        /* Subtle Top-Left Atmospheric Wave Ribbon */
        .hero-top-ribbon {
            position: absolute;
            top: 0;
            left: 0;
            width: min(680px, 75vw);
            height: auto;
            pointer-events: none;
            z-index: 0;
        }

        .hero-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: minmax(0, 1.04fr) minmax(0, 0.96fr);
            gap: 2.5rem;
            align-items: center;
            padding-bottom: 1.5rem;
        }

        /* Purpose-gated institutional identity badge (R-09): names the school unit not stated in H1, architectural 8px radius, no pulsing dot */
        .identity-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.36rem 0.8rem;
            border-radius: var(--radius-xs);
            background-color: rgba(219, 234, 254, 0.78);
            border: 1px solid rgba(191, 219, 254, 0.95);
            color: var(--primary-deep);
            font-size: 0.81rem;
            font-weight: 700;
            margin-bottom: 1.15rem;
        }

        .hero-headline {
            font-size: clamp(2.15rem, 3.65vw, 3.2rem);
            line-height: 1.12;
            max-width: 16.5ch;
            margin-bottom: 1.15rem;
            color: var(--navy);
            letter-spacing: -0.03em;
        }

        .hero-lead {
            font-size: 1.05rem;
            font-weight: 500;
            line-height: 1.66;
            color: var(--text-body);
            max-width: 50ch;
            margin-bottom: 1.85rem;
        }

        .hero-cta-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.8rem;
        }

        /* Frameless Natural 3D Composition Stage (No Boxy Card Border) */
        .hero-visual-stage {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 0;
        }

        .hero-organic-aura {
            position: absolute;
            inset: 4% -4% 2% 4%;
            z-index: 0;
            pointer-events: none;
        }

        .hero-scene-wrap {
            position: relative;
            z-index: 1;
            width: 100%;
            transform: translate3d(var(--tx, 0px), var(--ty, 0px), 0);
            transition: transform 0.3s var(--ease-out);
        }

        .hero-scene-img {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            border-radius: 28px;
            -webkit-mask-image: radial-gradient(112% 106% at 54% 50%, #000000 72%, rgba(0, 0, 0, 0.88) 86%, transparent 100%);
            mask-image: radial-gradient(112% 106% at 54% 50%, #000000 72%, rgba(0, 0, 0, 0.88) 86%, transparent 100%);
        }

        /* Single Crisp Verification Callout (Glassmorphism element 2 of 2, R-10) */
        .hero-status-callout {
            position: absolute;
            top: 8%;
            right: 2%;
            z-index: 3;
            display: inline-flex;
            align-items: center;
            gap: 0.68rem;
            padding: 0.7rem 1rem;
            border-radius: var(--radius-md);
            background-color: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(219, 234, 254, 0.95);
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.08);
        }

        .callout-check-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background-color: var(--emerald-bg);
            border: 1px solid var(--emerald-border);
            color: var(--emerald);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .callout-title {
            display: block;
            font-size: 0.84rem;
            font-weight: 800;
            line-height: 1.2;
            color: var(--navy);
        }

        .callout-sub {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-top: 0.1rem;
        }

        /* =========================================================
           3. EXCLUSIVE UNIFIED HORIZONTAL STATISTICS PANEL + WAVE 2
           ========================================================= */
        .stats-bridge-section {
            position: relative;
            background-color: #F6FAFF;
            padding-top: 0.25rem;
        }

        .stats-panel-wrap {
            position: relative;
            z-index: 6;
            margin-top: -2.6rem;
        }

        .stats-horizontal-panel {
            background-color: var(--surface);
            border: 1px solid var(--border-soft);
            border-radius: 22px;
            padding: 1.55rem 2.15rem;
            box-shadow: var(--shadow-bridge);
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1.5rem;
            align-items: center;
        }

        .stat-cell {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding-right: 1.25rem;
            border-right: 1px solid var(--border);
            min-width: 0;
        }

        .stat-cell:last-child {
            border-right: none;
            padding-right: 0;
        }

        .stat-circle-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-circle-icon.is-blue {
            background-color: var(--primary-soft);
            border: 1px solid var(--sky-mid);
            color: var(--primary);
        }

        .stat-circle-icon.is-indigo {
            background-color: var(--indigo-bg);
            border: 1px solid var(--indigo-border);
            color: var(--indigo-ink);
        }

        .stat-circle-icon.is-emerald {
            background-color: var(--emerald-bg);
            border: 1px solid var(--emerald-border);
            color: var(--emerald);
        }

        .stat-circle-icon.is-amber {
            background-color: var(--amber-bg);
            border: 1px solid var(--amber-border);
            color: var(--amber-solid);
        }

        .stat-figure {
            display: block;
            font-size: clamp(1.45rem, 2.1vw, 1.8rem);
            font-weight: 800;
            line-height: 1.12;
            color: var(--navy);
            letter-spacing: -0.025em;
            font-variant-numeric: tabular-nums;
        }

        .stat-label {
            display: block;
            font-size: 0.86rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-top: 0.18rem;
        }

        /* =========================================================
           4. EDITORIAL KEUNGGULAN SISTEM (ASYMMETRIC SPLIT + STAGGERED CARDS)
           ========================================================= */
        .section-features {
            position: relative;
            padding-top: 3.5rem;
            padding-bottom: 2.5rem;
            background-color: var(--surface);
            overflow: hidden;
        }

        /* Organic decorative wave flowing behind the right feature column */
        .features-bg-wave {
            position: absolute;
            right: 0;
            bottom: 4%;
            width: min(760px, 70vw);
            height: auto;
            pointer-events: none;
            z-index: 0;
        }

        .editorial-overline {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.75rem;
        }

        .editorial-overline::before {
            content: "";
            width: 20px;
            height: 2px;
            border-radius: 2px;
            background-color: var(--primary);
            flex-shrink: 0;
        }

        .editorial-split-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: minmax(0, 0.82fr) minmax(0, 1.18fr);
            gap: 3rem;
            align-items: start;
            margin-bottom: 3.5rem;
        }

        .editorial-sticky-intro {
            padding-top: 0.5rem;
        }

        .section-title {
            font-size: clamp(1.75rem, 2.75vw, 2.35rem);
            line-height: 1.17;
            margin-bottom: 0.9rem;
            color: var(--navy);
        }

        .section-subtitle {
            font-size: 1rem;
            font-weight: 500;
            color: var(--text-muted);
            line-height: 1.65;
        }

        .editorial-intro-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.75rem;
            margin-top: 1.65rem;
        }

        /* Asymmetric Staggered Feature Cards (R-14: varied hierarchy & staggered vertical rhythm, not 4 uniform stamped boxes) */
        .editorial-cards-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.25rem;
            align-items: start;
        }

        .editorial-feature-card {
            background-color: var(--surface);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 1.6rem 1.5rem;
            box-shadow: var(--shadow-card);
            transition: transform 0.22s var(--ease-out), box-shadow 0.22s var(--ease-out), border-color 0.22s var(--ease-out);
        }

        .editorial-feature-card.is-primary-card {
            border-color: var(--sky-border);
            background-color: #FCFDFF;
        }

        .editorial-feature-card.is-staggered {
            margin-top: 1.5rem;
        }

        .editorial-feature-card:hover {
            transform: translateY(-4px);
            border-color: var(--sky-border);
            box-shadow: var(--shadow-card-hover);
        }

        .feature-head-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 1.05rem;
        }

        .feature-icon-circle {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .feature-meta-tag {
            font-size: 0.74rem;
            font-weight: 700;
            padding: 0.22rem 0.6rem;
            border-radius: 6px;
            background-color: var(--bg-canvas);
            color: var(--text-muted);
            border: 1px solid var(--border-soft);
        }

        .feature-card-title {
            font-size: 1.08rem;
            font-weight: 800;
            margin-bottom: 0.45rem;
            color: var(--navy);
        }

        .feature-card-desc {
            font-size: 0.91rem;
            font-weight: 500;
            color: var(--text-muted);
            line-height: 1.58;
        }

        /* Interactive Live Simulator Strip (Solid Clean Surfaces, Zero Gradient Clutter) */
        .simulator-shell {
            position: relative;
            z-index: 2;
            background-color: var(--bg-canvas);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-xl);
            padding: 2rem;
            display: grid;
            grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);
            gap: 2rem;
            align-items: center;
        }

        .workbench-card {
            background-color: var(--surface);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 1.35rem;
            box-shadow: var(--shadow-xs);
        }

        .workbench-tabs {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.4rem;
            padding: 0.3rem;
            background-color: var(--bg-canvas);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            margin-bottom: 1.15rem;
        }

        .workbench-tab-btn {
            min-height: 42px;
            border: none;
            border-radius: 9px;
            background: transparent;
            font-family: var(--font-sans);
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--text-muted);
            transition: background-color 0.16s ease, color 0.16s ease, box-shadow 0.16s ease;
        }

        .workbench-tab-btn[aria-selected="true"] {
            background-color: var(--primary);
            color: #FFFFFF;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2);
        }

        .workbench-pane {
            display: none;
        }

        .workbench-pane.is-active {
            display: block;
        }

        .sim-row-item {
            display: grid;
            grid-template-columns: 44px minmax(0, 1fr) auto;
            gap: 0.85rem;
            align-items: center;
            padding: 0.6rem 0.75rem;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-sm);
            margin-bottom: 0.55rem;
            background-color: var(--bg-canvas);
        }

        .sim-thumb {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid var(--border);
        }

        .sim-bar-track {
            width: 100%;
            height: 7px;
            background-color: #E2E8F0;
            border-radius: var(--radius-pill);
            overflow: hidden;
            margin-top: 0.3rem;
        }

        .sim-bar-fill {
            width: 100%;
            height: 100%;
            background-color: var(--emerald);
            transform-origin: left center;
            transition: transform 0.25s var(--ease-out);
        }

        .btn-sim-action {
            min-height: 40px;
            padding: 0.4rem 0.9rem;
            border-radius: 9px;
            border: 1px solid var(--sky-border);
            background-color: var(--primary-soft);
            color: var(--primary-deep);
            font-family: var(--font-sans);
            font-size: 0.8rem;
            font-weight: 700;
            transition: background-color 0.16s ease, color 0.16s ease;
        }

        .btn-sim-action:hover {
            background-color: var(--sky-mid);
        }

        .btn-sim-action.is-borrowed {
            background-color: var(--emerald-bg);
            border-color: var(--emerald-border);
            color: var(--emerald-ink);
        }

        .calc-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
            margin-block: 0.85rem;
        }

        .stepper-control {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: var(--bg-canvas);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.25rem;
        }

        .stepper-btn {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background-color: var(--surface);
            font-weight: 800;
            font-size: 0.95rem;
            color: var(--navy);
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .stepper-btn:hover {
            background-color: var(--primary-soft);
            border-color: var(--sky-border);
        }

        .calc-summary-strip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.85rem 1rem;
            border-radius: var(--radius-sm);
            background-color: var(--primary-soft);
            border: 1px solid var(--sky-mid);
        }

        /* =========================================================
           5. SECTION ALUR PEMINJAMAN (SOFT SKY SECTION WITH WAVE IN & OUT)
           ========================================================= */
        .section-workflow {
            padding-block: 3.5rem;
            background-color: var(--sky-tint);
            position: relative;
        }

        .workflow-header-row {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 2rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }

        .workflow-progress-track {
            width: 100%;
            height: 6px;
            background-color: var(--sky-mid);
            border-radius: var(--radius-pill);
            overflow: hidden;
            margin-bottom: 1.65rem;
        }

        .workflow-progress-fill {
            width: 100%;
            height: 100%;
            background-color: var(--primary);
            transform: scaleX(0.25);
            transform-origin: left center;
            transition: transform 0.3s var(--ease-out);
        }

        .workflow-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1.25rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .workflow-step-card {
            background-color: var(--surface);
            border: 1.5px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            box-shadow: var(--shadow-xs);
            transition: transform 0.2s var(--ease-out), box-shadow 0.2s var(--ease-out), border-color 0.2s var(--ease-out);
        }

        .workflow-step-card:hover,
        .workflow-step-card.is-current {
            transform: translateY(-4px);
            border-color: var(--primary);
            box-shadow: var(--shadow-card-hover);
        }

        .step-badge-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .step-number-tag {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.26rem 0.68rem;
            border-radius: var(--radius-xs);
            font-family: var(--font-mono);
            font-size: 0.78rem;
            font-weight: 700;
            background-color: var(--primary-soft);
            color: var(--primary-deep);
        }

        .workflow-step-card.is-current .step-number-tag {
            background-color: var(--primary);
            color: #FFFFFF;
        }

        .workflow-live-banner {
            margin-top: 1.4rem;
            background-color: var(--surface);
            border: 1px solid var(--sky-border);
            border-radius: var(--radius-md);
            padding: 0.95rem 1.35rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        /* =========================================================
           6. PEMBAGIAN AKSES PENGGUNA (ENTERPRISE ROLE PORTAL)
           ========================================================= */
        .section-roles {
            padding-block: 4rem;
            background-color: var(--surface);
        }

        .roles-editorial-banner {
            background-color: var(--sky-tint);
            border: 1px solid var(--sky-mid);
            border-radius: var(--radius-xl);
            padding: 2rem 2.35rem;
            margin-bottom: 1.85rem;
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
            gap: 2rem;
            align-items: center;
            overflow: hidden;
        }

        .roles-banner-art {
            border-radius: var(--radius-md);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.95);
            box-shadow: var(--shadow-card);
        }

        .roles-banner-art img {
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
        }

        .roles-cards-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1.4rem;
            align-items: stretch;
        }

        .role-portal-card {
            background-color: var(--surface);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 1.75rem;
            box-shadow: var(--shadow-card);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 1.5rem;
            transition: transform 0.22s var(--ease-out), box-shadow 0.22s var(--ease-out), border-color 0.22s var(--ease-out);
        }

        .role-portal-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-card-hover);
        }

        .role-portal-card.is-blue:hover { border-color: #93C5FD; }
        .role-portal-card.is-emerald:hover { border-color: #6EE7B7; }
        .role-portal-card.is-amber:hover { border-color: #FCD34D; }

        .role-card-header {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            margin-bottom: 1rem;
        }

        .role-icon-badge {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .role-eyebrow {
            display: block;
            font-size: 0.77rem;
            font-weight: 700;
            margin-bottom: 0.1rem;
        }

        .role-name {
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--navy);
        }

        .role-desc {
            font-size: 0.91rem;
            font-weight: 500;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 1.15rem;
        }

        .role-perm-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 0.6rem;
        }

        .role-perm-list li {
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
            font-size: 0.89rem;
            font-weight: 600;
            color: var(--navy-soft);
        }

        .perm-check {
            width: 20px;
            height: 20px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .btn-role-blue {
            width: 100%;
            min-height: 46px;
            border-radius: var(--radius-sm);
            background-color: var(--primary);
            color: #FFFFFF;
            font-weight: 700;
            font-size: 0.91rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: background-color 0.18s var(--ease-out), transform 0.18s var(--ease-out);
        }

        .btn-role-blue:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
            color: #FFFFFF;
        }

        .btn-role-emerald {
            width: 100%;
            min-height: 46px;
            border-radius: var(--radius-sm);
            background-color: var(--emerald-bg);
            border: 1.5px solid var(--emerald-border);
            color: var(--emerald-ink);
            font-weight: 800;
            font-size: 0.91rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: background-color 0.18s var(--ease-out), color 0.18s var(--ease-out), border-color 0.18s var(--ease-out), transform 0.18s var(--ease-out);
        }

        .btn-role-emerald:hover {
            background-color: var(--emerald-solid);
            border-color: var(--emerald-solid);
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        .btn-role-amber {
            width: 100%;
            min-height: 46px;
            border-radius: var(--radius-sm);
            background-color: var(--amber-bg);
            border: 1.5px solid var(--amber-border);
            color: var(--amber-ink);
            font-weight: 800;
            font-size: 0.91rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: background-color 0.18s var(--ease-out), color 0.18s var(--ease-out), border-color 0.18s var(--ease-out), transform 0.18s var(--ease-out);
        }

        .btn-role-amber:hover {
            background-color: var(--amber-solid);
            border-color: var(--amber-solid);
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        /* =========================================================
           7. KATALOG INVENTARIS ALAT + WAVE TRANSITION INTO FOOTER
           ========================================================= */
        .section-catalog {
            padding-top: 4rem;
            padding-bottom: 2.5rem;
            background-color: var(--bg-canvas);
            border-top: 1px solid var(--border-soft);
        }

        .catalog-hero-banner {
            background-color: var(--surface);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-xl);
            padding: 1.9rem 2.25rem;
            margin-bottom: 1.4rem;
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
            gap: 2rem;
            align-items: center;
            box-shadow: var(--shadow-xs);
        }

        .catalog-banner-art {
            border-radius: var(--radius-md);
            overflow: hidden;
            border: 1px solid var(--sky-mid);
        }

        .catalog-banner-art img {
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
        }

        .catalog-filter-bar {
            background-color: var(--surface);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 0.95rem 1.15rem;
            box-shadow: var(--shadow-xs);
            margin-bottom: 1.55rem;
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(0, 0.85fr) minmax(0, 0.85fr) auto;
            gap: 0.8rem;
            align-items: center;
        }

        .search-box-modern {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-box-icon {
            position: absolute;
            left: 14px;
            color: var(--text-muted);
            pointer-events: none;
        }

        .search-input-modern {
            width: 100%;
            min-height: 46px;
            padding: 0.6rem 1rem 0.6rem 2.7rem;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border);
            background-color: var(--bg-canvas);
            font-family: var(--font-sans);
            font-size: 0.91rem;
            font-weight: 600;
            color: var(--navy);
            transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease;
        }

        .search-input-modern:focus {
            background-color: var(--surface);
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
            outline: none;
        }

        .select-modern {
            width: 100%;
            min-height: 46px;
            padding: 0.6rem 0.95rem;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border);
            background-color: var(--bg-canvas);
            font-family: var(--font-sans);
            font-size: 0.89rem;
            font-weight: 600;
            color: var(--navy);
            transition: border-color 0.16s ease, background-color 0.16s ease;
        }

        .select-modern:focus {
            background-color: var(--surface);
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
            outline: none;
        }

        .view-mode-switch {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.25rem;
            background-color: var(--bg-canvas);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
        }

        .view-mode-btn {
            width: 40px;
            height: 40px;
            border: none;
            border-radius: 9px;
            background: transparent;
            color: var(--text-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.16s ease, color 0.16s ease;
        }

        .view-mode-btn.is-active {
            background-color: var(--primary);
            color: #FFFFFF;
        }

        .catalog-workspace {
            display: grid;
            grid-template-columns: 276px minmax(0, 1fr);
            gap: 1.6rem;
            align-items: start;
        }

        .catalog-sidebar {
            background-color: var(--surface);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 1.2rem;
            box-shadow: var(--shadow-xs);
            position: sticky;
            top: 94px;
            min-width: 0;
            overflow: hidden;
        }

        .sidebar-heading {
            font-size: 0.95rem;
            font-weight: 800;
            color: var(--navy);
            margin-bottom: 0.9rem;
            padding-bottom: 0.7rem;
            border-bottom: 1px solid var(--border-soft);
        }

        .cat-filter-list {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 0.35rem;
        }

        .cat-filter-btn {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            min-height: 44px;
            padding: 0.5rem 0.72rem;
            border-radius: 10px;
            border: 1px solid transparent;
            background-color: transparent;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            overflow: hidden;
            font-family: var(--font-sans);
            font-size: 0.86rem;
            font-weight: 600;
            color: var(--text-body);
            text-align: left;
            transition: background-color 0.16s ease, color 0.16s ease, border-color 0.16s ease;
        }

        .cat-filter-btn:hover {
            background-color: var(--bg-canvas);
            color: var(--navy);
        }

        .cat-filter-btn.is-active {
            background-color: var(--primary-soft);
            border-color: var(--sky-border);
            color: var(--primary-deep);
            font-weight: 800;
        }

        .cat-radio-dot {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 2px solid #CBD5E1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .cat-filter-btn.is-active .cat-radio-dot {
            border-color: var(--primary);
            background-color: var(--primary);
            box-shadow: inset 0 0 0 3px #FFFFFF;
        }

        .cat-count-pill {
            font-family: var(--font-mono);
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.12rem 0.5rem;
            border-radius: var(--radius-pill);
            background-color: var(--bg-canvas);
            color: var(--text-muted);
            flex-shrink: 0;
        }

        .cat-filter-btn.is-active .cat-count-pill {
            background-color: var(--sky-mid);
            color: var(--primary-deep);
        }

        .catalog-meta-strip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-bottom: 1rem;
            font-size: 0.87rem;
            font-weight: 600;
            color: var(--text-muted);
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1.3rem;
        }

        .product-card {
            background-color: var(--surface);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-card);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.22s var(--ease-out), box-shadow 0.22s var(--ease-out), border-color 0.22s var(--ease-out);
        }

        .product-card:hover {
            transform: translateY(-4px);
            border-color: var(--sky-border);
            box-shadow: var(--shadow-card-hover);
        }

        .product-media {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 10.5;
            background-color: #F1F5F9;
            overflow: hidden;
            border-bottom: 1px solid var(--border-soft);
            flex-shrink: 0;
        }

        .product-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.36s var(--ease-out);
        }

        .product-card:hover .product-img {
            transform: scale(1.04);
        }

        .badge-avail {
            position: absolute;
            top: 12px;
            right: 12px;
            padding: 0.28rem 0.72rem;
            border-radius: var(--radius-pill);
            font-size: 0.75rem;
            font-weight: 800;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.12);
        }

        .badge-avail.is-ready {
            background-color: var(--emerald-solid);
            border: 1px solid #10B981;
            color: #FFFFFF;
        }

        .badge-avail.is-empty {
            background-color: #B91C1C;
            color: #FFFFFF;
        }

        .badge-code-chip {
            position: absolute;
            bottom: 10px;
            left: 12px;
            padding: 0.2rem 0.58rem;
            border-radius: 7px;
            background-color: rgba(15, 23, 42, 0.8);
            color: #FFFFFF;
            font-family: var(--font-mono);
            font-size: 0.72rem;
            font-weight: 700;
        }

        .product-body {
            padding: 1.2rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .product-room-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.35rem;
        }

        .product-title {
            font-size: 1.02rem;
            font-weight: 800;
            line-height: 1.35;
            color: var(--navy);
            margin-bottom: 0.85rem;
        }

        .product-specs-box {
            margin-top: auto;
            background-color: var(--bg-canvas);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-sm);
            padding: 0.72rem 0.82rem;
            margin-bottom: 0.9rem;
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 0.4rem;
            font-size: 0.81rem;
        }

        .spec-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            min-width: 0;
        }

        .spec-k {
            color: var(--text-muted);
            font-weight: 600;
        }

        .spec-v {
            color: var(--navy);
            font-weight: 800;
            text-align: right;
        }

        .product-footer-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.55rem;
            min-width: 0;
        }

        .cat-pill-soft {
            font-size: 0.74rem;
            font-weight: 700;
            padding: 0.3rem 0.62rem;
            border-radius: var(--radius-xs);
            background-color: var(--primary-soft);
            color: var(--primary-deep);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            min-width: 0;
            max-width: 55%;
        }

        .btn-borrow-card {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            min-height: 40px;
            padding: 0.42rem 0.92rem;
            border-radius: 10px;
            background-color: var(--primary);
            color: #FFFFFF;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            flex-shrink: 0;
            transition: background-color 0.16s ease, transform 0.16s ease;
        }

        .btn-borrow-card:hover {
            background-color: var(--primary-hover);
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        .catalog-table-card {
            background-color: var(--surface);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xs);
            overflow-x: auto;
        }

        .saas-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.9rem;
        }

        .saas-table th {
            background-color: var(--bg-canvas);
            color: var(--text-body);
            font-size: 0.82rem;
            font-weight: 800;
            padding: 0.9rem 1.1rem;
            border-bottom: 1.5px solid var(--border);
            white-space: nowrap;
        }

        .saas-table td {
            padding: 0.9rem 1.1rem;
            border-bottom: 1px solid var(--border-soft);
            vertical-align: middle;
            font-weight: 600;
        }

        .saas-table tbody tr:last-child td {
            border-bottom: none;
        }

        .saas-table tbody tr:hover {
            background-color: #F8FBFF;
        }

        .status-chip {
            display: inline-flex;
            align-items: center;
            padding: 0.24rem 0.65rem;
            border-radius: var(--radius-pill);
            font-size: 0.76rem;
            font-weight: 700;
        }

        .status-chip.ok { background-color: var(--emerald-bg); color: var(--emerald-ink); border: 1px solid var(--emerald-border); }
        .status-chip.warn { background-color: var(--amber-bg); color: var(--amber-ink); border: 1px solid var(--amber-border); }
        .status-chip.err { background-color: var(--danger-bg); color: var(--danger-ink); border: 1px solid var(--danger-border); }

        .empty-catalog-state {
            background-color: var(--surface);
            border: 1.5px dashed var(--border);
            border-radius: var(--radius-lg);
            padding: 3rem 1.5rem;
            text-align: center;
        }

        .is-hidden {
            display: none !important;
        }

        .is-filtering {
            opacity: 0.55;
            transition: opacity 0.15s ease;
        }

        /* =========================================================
           8. INSTITUTIONAL FOOTER WITH ORGANIC WAVE ENTRY
           ========================================================= */
        .footer-wave-wrap {
            background-color: var(--bg-canvas);
            margin-bottom: -1px;
        }

        .site-footer {
            background-color: var(--navy);
            color: #F8FAFC;
            padding-top: 2.5rem;
            padding-bottom: 2.25rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.45fr) minmax(0, 0.85fr) minmax(0, 0.85fr) minmax(0, 0.85fr);
            gap: 2.25rem;
            padding-bottom: 2.35rem;
            border-bottom: 1px solid rgba(148, 163, 184, 0.18);
        }

        .footer-desc {
            margin-top: 1rem;
            font-size: 0.9rem;
            color: #CBD5E1;
            max-width: 40ch;
            line-height: 1.65;
        }

        .footer-heading {
            font-size: 0.92rem;
            font-weight: 800;
            color: #FFFFFF;
            margin-bottom: 0.95rem;
        }

        .footer-links {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 0.5rem;
        }

        .footer-links a {
            display: inline-flex;
            align-items: center;
            min-height: 32px;
            color: #CBD5E1;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
            transition: color 0.16s ease;
        }

        .footer-links a:hover {
            color: #93C5FD;
        }

        .footer-bottom {
            padding-top: 1.45rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            font-size: 0.84rem;
            color: #94A3B8;
        }

        /* =========================================================
           9. PURPOSEFUL MICRO-INTERACTIONS & REDUCED MOTION
           ========================================================= */
        @media (prefers-reduced-motion: no-preference) {
            html.js .reveal-up {
                opacity: 0;
                transform: translateY(16px);
                transition: opacity 0.45s var(--ease-out), transform 0.45s var(--ease-out);
            }
            html.js .reveal-up.is-visible {
                opacity: 1;
                transform: translateY(0);
            }
            @keyframes cardFadeIn {
                from { opacity: 0; transform: translateY(6px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .card-pop {
                animation: cardFadeIn 0.24s var(--ease-out) both;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
            .hero-scene-wrap { transform: none !important; }
        }

        /* =========================================================
           10. MULTI-BREAKPOINT RESPONSIVE DESIGN (DESKTOP -> TABLET -> MOBILE)
           ========================================================= */
        @media (max-width: 1120px) {
            .nav-menu {
                display: none;
            }
            .btn-mobile-toggle {
                display: inline-flex;
            }
            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .catalog-filter-bar {
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            }
        }

        @media (max-width: 960px) {
            .hero-grid,
            .editorial-split-grid,
            .simulator-shell,
            .roles-editorial-banner,
            .roles-cards-grid,
            .catalog-hero-banner,
            .catalog-workspace {
                grid-template-columns: minmax(0, 1fr);
            }
            .editorial-feature-card.is-staggered {
                margin-top: 0;
            }
            .stats-panel-wrap {
                margin-top: -1.75rem;
            }
            .stats-horizontal-panel {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                padding: 1.35rem 1.5rem;
            }
            .stat-cell:nth-child(2) {
                border-right: none;
                padding-right: 0;
            }
            .workflow-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .catalog-sidebar {
                position: static;
            }
            .cat-filter-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .footer-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .hero-status-callout {
                top: 12px;
                right: 12px;
            }
        }

        @media (max-width: 640px) {
            .container-xl {
                padding-inline: 1rem;
            }
            .nav-inner {
                min-height: 68px;
            }
            .hero-section {
                padding-top: 1.75rem;
            }
            .hero-headline {
                font-size: clamp(1.85rem, 7.5vw, 2.3rem);
                max-width: 100%;
            }
            .section-features,
            .section-workflow,
            .section-roles,
            .section-catalog {
                padding-block: 2.85rem;
            }
            .stats-panel-wrap {
                margin-top: -1.15rem;
            }
            .stats-horizontal-panel,
            .editorial-cards-grid,
            .workflow-grid,
            .catalog-filter-bar,
            .cat-filter-list,
            .product-grid,
            .calc-grid-2,
            .footer-grid {
                grid-template-columns: minmax(0, 1fr);
            }
            .stat-cell {
                border-right: none;
                padding-right: 0;
                padding-bottom: 0.9rem;
                border-bottom: 1px solid var(--border-soft);
            }
            .stat-cell:last-child {
                border-bottom: none;
                padding-bottom: 0;
            }
            .roles-editorial-banner,
            .catalog-hero-banner,
            .simulator-shell {
                padding: 1.35rem;
            }
            .btn-icon-search {
                display: none;
            }
            .nav-right .btn-editorial-primary {
                padding: 0.5rem 0.95rem;
                font-size: 0.84rem;
                min-height: 44px;
            }
            .hero-status-callout {
                position: static;
                margin-top: 0.75rem;
                width: 100%;
            }
            .wave-transition svg {
                height: 44px;
            }
            .wave-transition.is-tall svg {
                height: 54px;
            }
        }
    </style>
</head>
<body>
    @php
        $unitAktif = $totalUnitTersedia ?? $featuredAlat->sum('stok_tersedia');
        $unitTotal = max($totalUnitStok ?? $featuredAlat->sum('stok_total'), 1);
    @endphp

    <a href="#main-content" class="skip-link">Langsung ke konten utama</a>

    <!-- 1. REFINED STICKY EDITORIAL NAVBAR -->
    <header class="site-header" id="siteHeader">
        <nav class="container-xl nav-inner" aria-label="Navigasi utama">
            <a href="#beranda" class="brand-lockup" aria-label="Beranda Peminjaman Alat SMK Telekomunikasi DU">
                <img src="{{ asset('images/logo-sarpras.svg') }}" alt="Logo SMK Telekomunikasi DU" width="40" height="40" class="brand-logo">
                <span>
                    <span class="brand-title">Peminjaman Alat</span>
                    <span class="brand-subtitle">SMK Telekomunikasi DU</span>
                </span>
            </a>

            <ul class="nav-menu" id="desktopNavMenu">
                <li><a href="#beranda" class="nav-link-editorial is-active">Beranda</a></li>
                <li><a href="#keunggulan" class="nav-link-editorial">Keunggulan Sistem</a></li>
                <li><a href="#cara-pinjam" class="nav-link-editorial">Alur Peminjaman</a></li>
                <li><a href="#hak-akses" class="nav-link-editorial">Peran Pengguna</a></li>
                <li><a href="#katalog" class="nav-link-editorial">Katalog Alat</a></li>
            </ul>

            <div class="nav-right">
                <button type="button" class="btn-icon-search" aria-label="Cari alat di katalog" title="Cari alat di katalog" onclick="focusCatalogSearch()">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2.2"/>
                        <path d="M16.5 16.5L20.5 20.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                </button>

                @auth
                    <a href="{{ route(Auth::user()->role . '.dashboard') }}" class="btn-editorial-primary">
                        <span>Dashboard Utama</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M5 12H19M13 6L19 12L13 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-editorial-primary">
                        <span>Masuk ke Sistem</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M5 12H19M13 6L19 12L13 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                @endauth

                <button type="button" class="btn-mobile-toggle" id="mobileMenuBtn" aria-expanded="false" aria-controls="mobileDrawer">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 7H20M4 12H20M4 17H15" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                    <span>Menu</span>
                </button>
            </div>
        </nav>

        <div class="mobile-drawer" id="mobileDrawer">
            <ul class="mobile-drawer-list">
                <li><a href="#beranda" class="mobile-nav-link">Beranda Utama</a></li>
                <li><a href="#keunggulan" class="mobile-nav-link">Keunggulan &amp; Simulasi Sistem</a></li>
                <li><a href="#cara-pinjam" class="mobile-nav-link">Alur Peminjaman Alat</a></li>
                <li><a href="#hak-akses" class="mobile-nav-link">Pembagian Peran Pengguna</a></li>
                <li><a href="#katalog" class="mobile-nav-link">Katalog Inventaris Alat</a></li>
            </ul>
        </div>
    </header>

    <main id="main-content">
        <!-- 2. EDITORIAL HERO SECTION + FRAMELESS 3D COMPOSITION + LAYERED WAVE TRANSITION 1 -->
        <section class="hero-section" id="beranda">
            <!-- Top-left organic layered ribbon -->
            <svg class="hero-top-ribbon" viewBox="0 0 680 280" fill="none" aria-hidden="true">
                <path d="M0 0H680C540 58 430 120 265 148C135 170 52 214 0 278V0Z" fill="#DBEAFE" fill-opacity="0.55"/>
                <path d="M0 0H490C378 44 298 92 178 112C88 128 34 166 0 212V0Z" fill="#BFDBFE" fill-opacity="0.38"/>
            </svg>

            <div class="container-xl">
                <div class="hero-grid">
                    <div>
                        <div class="identity-badge">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M12 3L20 7.5V16.5L12 21L4 16.5V7.5L12 3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                <path d="M4 7.5L12 12L20 7.5M12 12V21" stroke="currentColor" stroke-width="2"/>
                            </svg>
                            <span>Portal Resmi Unit Sarana &amp; Prasarana Sekolah</span>
                        </div>

                        <h1 class="hero-headline">Kelola Peminjaman Alat dengan Lebih Terstruktur.</h1>

                        <p class="hero-lead">
                            Sistem Informasi Peminjaman Inventaris SMK Telekomunikasi DU untuk memantau ketersediaan barang, mengajukan peminjaman kelas maupun laboratorium, dan mencatat pengembalian secara transparan.
                        </p>

                        <div class="hero-cta-row">
                            @auth
                                <a href="{{ route(Auth::user()->role . '.dashboard') }}" class="btn-editorial-primary">
                                    <span>Buka Ruang Kerja Anda</span>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M5 12H19M13 6L19 12L13 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>
                            @else
                                <a href="{{ route('login', ['role' => 'peminjam']) }}" class="btn-editorial-primary">
                                    <span>Mulai Peminjaman</span>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M5 12H19M13 6L19 12L13 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>
                            @endauth

                            <a href="#cara-pinjam" class="btn-editorial-secondary">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" stroke="#2563EB" stroke-width="2"/>
                                    <path d="M10.5 8.8L15.5 12L10.5 15.2V8.8Z" fill="#2563EB"/>
                                </svg>
                                <span>Pelajari Cara Kerja</span>
                            </a>
                        </div>
                    </div>

                    <!-- Open, Natural 3D School Inventory Scene (No Stiff Outer Card Frame) -->
                    <div class="hero-visual-stage" id="heroStageWrap">
                        <svg class="hero-organic-aura" viewBox="0 0 600 460" fill="none" aria-hidden="true">
                            <path d="M74 228C52 126 144 42 276 34C408 26 544 82 566 196C588 310 494 416 346 428C198 440 96 330 74 228Z" fill="#DBEAFE" fill-opacity="0.58"/>
                            <path d="M128 274C108 188 188 106 312 96C436 86 542 152 552 246C562 340 468 418 332 422C196 426 148 360 128 274Z" fill="#BFDBFE" fill-opacity="0.34"/>
                        </svg>

                        <div class="hero-scene-wrap" id="heroParallaxNode">
                            <img src="{{ asset('images/hero-inventaris-3d.jpg') }}"
                                 alt="Komposisi 3D mikroskop laboratorium, buku pelajaran, laptop, proyektor kelas, dan perlengkapan sekolah SMK Telekomunikasi DU"
                                 width="720"
                                 height="540"
                                 fetchpriority="high"
                                 class="hero-scene-img">

                            <div class="hero-status-callout">
                                <span class="callout-check-circle" aria-hidden="true">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none">
                                        <path d="M12 3.5L19 6.8V12.2C19 16.4 16 19.6 12 20.8C8 19.6 5 16.4 5 12.2V6.8L12 3.5Z" fill="#D1FAE5" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/>
                                        <path d="M9 12.2L11.1 14.3L15.2 9.9" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span>
                                    <span class="callout-title">Sirkulasi Terverifikasi</span>
                                    <span class="callout-sub">{{ $totalTersedia }} Jenis Alat Siap Dipinjam</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ORGANIC WAVE TRANSITION 1: Asymmetric Multi-Layer Wave (Hero -> Statistics Panel) -->
            <div class="wave-transition is-tall" aria-hidden="true">
                <svg viewBox="0 0 1440 148" preserveAspectRatio="none">
                    <path fill="#BFDBFE" fill-opacity="0.46" d="M0,34 C230,118 540,126 875,62 C1130,14 1310,12 1440,48 L1440,148 L0,148 Z"></path>
                    <path fill="#DBEAFE" fill-opacity="0.78" d="M0,72 C310,16 695,134 1065,60 C1245,24 1365,38 1440,74 L1440,148 L0,148 Z"></path>
                    <path fill="#F6FAFF" d="M0,98 C355,142 825,40 1215,92 C1330,107 1398,112 1440,102 L1440,148 L0,148 Z"></path>
                </svg>
            </div>
        </section>

        <!-- 3. UNIFIED HORIZONTAL STATISTICS PANEL + ORGANIC WAVE TRANSITION 2 -->
        <section class="stats-bridge-section" aria-label="Ringkasan Statistik Inventaris">
            <div class="container-xl stats-panel-wrap">
                <div class="stats-horizontal-panel">
                    <div class="stat-cell">
                        <span class="stat-circle-icon is-blue" aria-hidden="true">
                            <svg width="23" height="23" viewBox="0 0 24 24" fill="none">
                                <path d="M12 3L20 7.5V16.5L12 21L4 16.5V7.5L12 3Z" fill="#DBEAFE" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                <path d="M4 7.5L12 12L20 7.5M12 12V21" stroke="currentColor" stroke-width="2"/>
                            </svg>
                        </span>
                        <div>
                            <span class="stat-figure" data-count="{{ $totalAlat }}">{{ $totalAlat }}</span>
                            <span class="stat-label">Jenis Alat</span>
                        </div>
                    </div>

                    <div class="stat-cell">
                        <span class="stat-circle-icon is-indigo" aria-hidden="true">
                            <svg width="23" height="23" viewBox="0 0 24 24" fill="none">
                                <rect x="4" y="5" width="16" height="14" rx="2.5" fill="#E0E7FF" stroke="currentColor" stroke-width="2"/>
                                <path d="M8 10H16M8 14H13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <div>
                            <span class="stat-figure" data-count="{{ $unitAktif }}">{{ $unitAktif }}</span>
                            <span class="stat-label">Unit Tersedia</span>
                        </div>
                    </div>

                    <div class="stat-cell">
                        <span class="stat-circle-icon is-emerald" aria-hidden="true">
                            <svg width="23" height="23" viewBox="0 0 24 24" fill="none">
                                <path d="M12 20.5C16.2 16.2 18.5 12.9 18.5 9.5C18.5 5.9 15.6 3.2 12 3.2C8.4 3.2 5.5 5.9 5.5 9.5C5.5 12.9 7.8 16.2 12 20.5Z" fill="#D1FAE5" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                <circle cx="12" cy="9.5" r="2.2" stroke="currentColor" stroke-width="2"/>
                            </svg>
                        </span>
                        <div>
                            <span class="stat-figure" data-count="{{ $totalKategori }}">{{ $totalKategori }}</span>
                            <span class="stat-label">Kategori Ruang</span>
                        </div>
                    </div>

                    <div class="stat-cell">
                        <span class="stat-circle-icon is-amber" aria-hidden="true">
                            <svg width="23" height="23" viewBox="0 0 24 24" fill="none">
                                <rect x="4" y="5" width="16" height="15" rx="2.5" fill="#FEF3C7" stroke="currentColor" stroke-width="2"/>
                                <path d="M8 3.5V6.5M16 3.5V6.5M4 9.5H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                <path d="M9.2 14.3L11.1 16.2L15 12.3" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <div>
                            <span class="stat-figure" data-count="{{ $totalSelesai }}">{{ $totalSelesai }}</span>
                            <span class="stat-label">Peminjaman Tuntas</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ORGANIC WAVE TRANSITION 2: Statistics Bridge -> White Editorial Features -->
            <div class="wave-transition" aria-hidden="true">
                <svg viewBox="0 0 1440 96" preserveAspectRatio="none">
                    <path fill="#DBEAFE" fill-opacity="0.42" d="M0,48 C360,92 920,4 1440,52 L1440,96 L0,96 Z"></path>
                    <path fill="#FFFFFF" d="M0,64 C420,16 980,88 1440,36 L1440,96 L0,96 Z"></path>
                </svg>
            </div>
        </section>

        <!-- 4. EDITORIAL KEUNGGULAN SISTEM (ASYMMETRIC SPLIT + LIVE WORKBENCH) -->
        <section class="section-features" id="keunggulan">
            <!-- Subtle asymmetric organic wave behind right feature cards -->
            <svg class="features-bg-wave" viewBox="0 0 760 360" fill="none" aria-hidden="true">
                <path d="M760 44C620 62 518 148 372 198C226 248 94 246 0 360H760V44Z" fill="#EFF6FF"/>
                <path d="M760 124C642 138 548 206 418 248C288 290 168 296 74 360H760V124Z" fill="#DBEAFE" fill-opacity="0.45"/>
            </svg>

            <div class="container-xl reveal-up">
                <div class="editorial-split-grid">
                    <!-- Left Editorial Heading & Narrative -->
                    <div class="editorial-sticky-intro">
                        <span class="editorial-overline">Mengapa Memilih Sistem Ini?</span>
                        <h2 class="section-title">Solusi Modern untuk Manajemen Inventaris Sekolah</h2>
                        <p class="section-subtitle">
                            Menggantikan buku catatan manual dengan sistem sirkulasi terpusat. Siswa, bapak/ibu guru, serta petugas ruang sarpras dapat memantau ketersediaan barang dan jadwal pengembalian dengan cepat dan terorganisir.
                        </p>

                        <div class="editorial-intro-actions">
                            <a href="#cara-pinjam" class="btn-editorial-primary">Pelajari Alur Sistem</a>
                            <a href="#simulasi-interaktif" class="btn-editorial-secondary">Uji Simulasi Stok</a>
                        </div>
                    </div>

                    <!-- Right Asymmetric Staggered Feature Cards -->
                    <div class="editorial-cards-grid">
                        <article class="editorial-feature-card is-primary-card">
                            <div class="feature-head-row">
                                <span class="feature-icon-circle" style="background-color: #EFF6FF; color: #2563EB; border: 1px solid #DBEAFE;" aria-hidden="true">
                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none">
                                        <path d="M12 4V12L17 15" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="2"/>
                                    </svg>
                                </span>
                                <span class="feature-meta-tag">Pengajuan Daring</span>
                            </div>
                            <h3 class="feature-card-title">Proses Cepat</h3>
                            <p class="feature-card-desc">
                                Ajukan peminjaman proyektor kelas, mikroskop laboratorium, atau alat olahraga langsung dari portal tanpa mengantre buku tulis manual.
                            </p>
                        </article>

                        <article class="editorial-feature-card is-staggered">
                            <div class="feature-head-row">
                                <span class="feature-icon-circle" style="background-color: #ECFDF5; color: #059669; border: 1px solid #A7F3D0;" aria-hidden="true">
                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none">
                                        <path d="M12 3.2L19.5 6.8V12.4C19.5 16.9 16.3 20.3 12 21.6C7.7 20.3 4.5 16.9 4.5 12.4V6.8L12 3.2Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M8.8 12.2L11 14.4L15.4 9.8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span class="feature-meta-tag">Basis Data Tunggal</span>
                            </div>
                            <h3 class="feature-card-title">Data Terpusat</h3>
                            <p class="feature-card-desc">
                                Seluruh kapasitas unit, kondisi fisik barang, pemicu pemotongan stok otomatis, dan riwayat aktivitas tersimpan rapi dalam satu sistem.
                            </p>
                        </article>

                        <article class="editorial-feature-card">
                            <div class="feature-head-row">
                                <span class="feature-icon-circle" style="background-color: #EEF2FF; color: #3730A3; border: 1px solid #C7D2FE;" aria-hidden="true">
                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none">
                                        <rect x="4" y="4" width="16" height="16" rx="3" stroke="currentColor" stroke-width="2"/>
                                        <path d="M8.5 15.5V11.5M12 15.5V8.5M15.5 15.5V13" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                                    </svg>
                                </span>
                                <span class="feature-meta-tag">Pantauan Langsung</span>
                            </div>
                            <h3 class="feature-card-title">Transparan</h3>
                            <p class="feature-card-desc">
                                Ketahui sisa unit aktif di setiap ruang penyimpanan, tenggat tanggal pengembalian, serta rincian denda keterlambatan sejak awal.
                            </p>
                        </article>

                        <article class="editorial-feature-card is-staggered">
                            <div class="feature-head-row">
                                <span class="feature-icon-circle" style="background-color: #FFFBEB; color: #B45309; border: 1px solid #FDE68A;" aria-hidden="true">
                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none">
                                        <rect x="3.5" y="4.5" width="17" height="12.5" rx="2.2" stroke="currentColor" stroke-width="2"/>
                                        <path d="M8.5 20H15.5M12 17V20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                </span>
                                <span class="feature-meta-tag">Lintas Perangkat</span>
                            </div>
                            <h3 class="feature-card-title">Antarmuka Modern</h3>
                            <p class="feature-card-desc">
                                Tata letak bersih, kontras teks teruji, dan navigasi responsif yang nyaman diakses dari komputer laboratorium, laptop guru, maupun ponsel.
                            </p>
                        </article>
                    </div>
                </div>

                <!-- Live Interactive Simulator Strip -->
                <div class="simulator-shell" id="simulasi-interaktif">
                    <div>
                        <span class="editorial-overline">Pratinjau Interaktif</span>
                        <h3 style="font-size: 1.45rem; margin-bottom: 0.65rem;">Simulasi Saldo Stok &amp; Perhitungan Denda Otomatis</h3>
                        <p style="color: var(--text-body); font-size: 0.95rem; margin-bottom: 1.2rem;">
                            Basis data dilengkapi pemicu otomatis (<code>Trigger SQL</code>) untuk memotong serta memulihkan saldo stok unit, ditambah fungsi perhitungan denda harian (<code>fn_hitung_denda</code>) yang presisi.
                        </p>
                        <div style="display: flex; flex-wrap: wrap; gap: 0.65rem;">
                            <a href="#katalog" class="btn-editorial-secondary" style="padding: 0.5rem 1.1rem; min-height: 44px; font-size: 0.86rem;">Lihat Katalog Lengkap</a>
                            @guest
                                <a href="{{ route('login') }}" class="btn-editorial-primary" style="padding: 0.5rem 1.1rem; min-height: 44px; font-size: 0.86rem;">Coba Akun Evaluasi UKK</a>
                            @endguest
                        </div>
                    </div>

                    <div class="workbench-card">
                        <div class="workbench-tabs" role="tablist" aria-label="Simulasi Sistem">
                            <button type="button" class="workbench-tab-btn" role="tab" id="tab-stok" aria-selected="true" aria-controls="pane-stok" onclick="switchWorkbenchTab('stok')">
                                Simulasi Saldo Stok
                            </button>
                            <button type="button" class="workbench-tab-btn" role="tab" id="tab-denda" aria-selected="false" aria-controls="pane-denda" onclick="switchWorkbenchTab('denda')">
                                Kalkulator Denda Harian
                            </button>
                        </div>

                        <!-- Pane 1: Stock Simulator -->
                        <div id="pane-stok" class="workbench-pane is-active" role="tabpanel" aria-labelledby="tab-stok">
                            @foreach ($featuredAlat->take(3) as $idx => $item)
                                @php
                                    $ratioSim = $item->stok_total > 0 ? round($item->stok_tersedia / $item->stok_total, 3) : 0;
                                @endphp
                                <div class="sim-row-item"
                                     data-sim-row="{{ $idx }}"
                                     data-orig-avail="{{ $item->stok_tersedia }}"
                                     data-orig-total="{{ max($item->stok_total, 1) }}">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->nama_alat }}" width="44" height="44" loading="lazy" class="sim-thumb">
                                    <div style="min-width: 0;">
                                        <div style="font-size: 0.86rem; font-weight: 800; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            {{ $item->nama_alat }}
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 0.65rem;">
                                            <div class="sim-bar-track" aria-hidden="true">
                                                <div class="sim-bar-fill" id="simBar{{ $idx }}" style="transform: scaleX({{ $ratioSim }});"></div>
                                            </div>
                                            <span style="font-family: var(--font-mono); font-size: 0.75rem; font-weight: 700; color: var(--text-muted); white-space: nowrap;" id="simCount{{ $idx }}">
                                                {{ $item->stok_tersedia }}/{{ $item->stok_total }}
                                            </span>
                                        </div>
                                    </div>
                                    @if ($item->stok_tersedia > 0)
                                        <button type="button" class="btn-sim-action" onclick="toggleSimBorrow({{ $idx }}, this)">Uji Pinjam</button>
                                    @else
                                        <span class="status-chip err">Habis</span>
                                    @endif
                                </div>
                            @endforeach
                            <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.5rem;">
                                Klik tombol <strong>Uji Pinjam</strong> untuk mencoba simulasi pengurangan dan pemulihan stok unit.
                            </p>
                        </div>

                        <!-- Pane 2: Fine Calculator -->
                        <div id="pane-denda" class="workbench-pane" role="tabpanel" aria-labelledby="tab-denda">
                            <div>
                                <label for="calcSelectAlat" style="display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 0.35rem;">Pilih Barang Inventaris</label>
                                <select id="calcSelectAlat" class="select-modern" onchange="recalcFine()">
                                    @foreach ($featuredAlat as $alat)
                                        <option value="{{ (int) $alat->denda_per_hari }}">
                                            {{ $alat->nama_alat }} (Rp {{ number_format($alat->denda_per_hari, 0, ',', '.') }}/hari)
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="calc-grid-2">
                                <div>
                                    <span style="display: block; font-size: 0.78rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.3rem;">Jumlah Unit</span>
                                    <div class="stepper-control">
                                        <button type="button" class="stepper-btn" aria-label="Kurangi unit" onclick="stepCalc('qty', -1)">-</button>
                                        <span style="font-family: var(--font-mono); font-size: 0.86rem; font-weight: 700;" id="calcQtyLabel">1 Unit</span>
                                        <button type="button" class="stepper-btn" aria-label="Tambah unit" onclick="stepCalc('qty', 1)">+</button>
                                    </div>
                                </div>
                                <div>
                                    <span style="display: block; font-size: 0.78rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.3rem;">Hari Terlambat</span>
                                    <div class="stepper-control">
                                        <button type="button" class="stepper-btn" aria-label="Kurangi hari terlambat" onclick="stepCalc('days', -1)">-</button>
                                        <span style="font-family: var(--font-mono); font-size: 0.86rem; font-weight: 700;" id="calcDaysLabel">0 Hari</span>
                                        <button type="button" class="stepper-btn" aria-label="Tambah hari terlambat" onclick="stepCalc('days', 1)">+</button>
                                    </div>
                                </div>
                            </div>

                            <div class="calc-summary-strip">
                                <div>
                                    <div style="font-size: 0.78rem; font-weight: 700; color: var(--text-muted);">Estimasi Denda (<code>fn_hitung_denda</code>)</div>
                                    <span class="status-chip ok" id="calcStatusBadge" style="margin-top: 0.2rem;">Tepat Waktu (Bebas Denda)</span>
                                </div>
                                <span style="font-family: var(--font-mono); font-size: 1.32rem; font-weight: 800; color: var(--primary-deep);" id="calcTotalOutput">Rp 0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ORGANIC WAVE TRANSITION 3A: White Features -> Soft Sky Workflow (#cara-pinjam) -->
        <div class="wave-transition" style="background-color: #FFFFFF;" aria-hidden="true">
            <svg viewBox="0 0 1440 116" preserveAspectRatio="none">
                <path fill="#BFDBFE" fill-opacity="0.38" d="M0,62 C260,12 620,108 1020,44 C1215,14 1355,28 1440,56 L1440,116 L0,116 Z"></path>
                <path fill="#DBEAFE" fill-opacity="0.65" d="M0,34 C340,106 790,18 1190,68 C1310,83 1390,78 1440,66 L1440,116 L0,116 Z"></path>
                <path fill="#EEF5FF" d="M0,80 C390,30 850,112 1260,64 C1345,54 1405,60 1440,70 L1440,116 L0,116 Z"></path>
            </svg>
        </div>

        <!-- 5. SECTION PENJELASAN ALUR PEMINJAMAN -->
        <section class="section-workflow" id="cara-pinjam">
            <div class="container-xl reveal-up">
                <div class="workflow-header-row">
                    <div style="max-width: 620px;">
                        <span class="editorial-overline">Alur Sirkulasi</span>
                        <h2 class="section-title">Empat Tahap Peminjaman Alat di Sekolah</h2>
                        <p class="section-subtitle">
                            Prosedur terstandar mulai dari pengecekan unit di katalog hingga pemeriksaan fisik barang saat kembali ke ruang sarpras.
                        </p>
                    </div>
                    <a href="#katalog" class="btn-editorial-secondary">Telusuri Katalog Alat</a>
                </div>

                <div class="workflow-progress-track" aria-hidden="true">
                    <div class="workflow-progress-fill" id="stepsProgressFill"></div>
                </div>

                <ol class="workflow-grid">
                    <li class="workflow-step-card is-current" tabindex="0" data-step="1" onclick="activateStep(1)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();activateStep(1);}">
                        <div class="step-badge-row">
                            <span class="step-number-tag">Tahap 01</span>
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="11" cy="11" r="7" stroke="#2563EB" stroke-width="2"/>
                                <path d="M16.5 16.5L20.5 20.5" stroke="#2563EB" stroke-width="2.2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <h3 class="feature-card-title">Pilih Alat di Katalog</h3>
                        <p class="feature-card-desc">Cari peralatan berdasarkan kategori atau ruangan, lalu pastikan unit tersedia dan kondisinya baik.</p>
                    </li>

                    <li class="workflow-step-card" tabindex="0" data-step="2" onclick="activateStep(2)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();activateStep(2);}">
                        <div class="step-badge-row">
                            <span class="step-number-tag">Tahap 02</span>
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="5" y="3.5" width="14" height="17" rx="2.5" stroke="#2563EB" stroke-width="2"/>
                                <path d="M9 9H15M9 13H15M9 17H12.5" stroke="#2563EB" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <h3 class="feature-card-title">Ajukan Jadwal Pinjam</h3>
                        <p class="feature-card-desc">Isi jumlah unit, tanggal pinjam, rencana tanggal pengembalian, serta keterangan kegiatan belajar.</p>
                    </li>

                    <li class="workflow-step-card" tabindex="0" data-step="3" onclick="activateStep(3)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();activateStep(3);}">
                        <div class="step-badge-row">
                            <span class="step-number-tag">Tahap 03</span>
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M12 3.5L19.5 7V12.5C19.5 16.9 16.3 20.3 12 21.5C7.7 20.3 4.5 16.9 4.5 12.5V7L12 3.5Z" stroke="#2563EB" stroke-width="2" stroke-linejoin="round"/>
                                <path d="M8.8 12.3L11 14.5L15.4 10" stroke="#2563EB" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <h3 class="feature-card-title">Verifikasi Petugas</h3>
                        <p class="feature-card-desc">Petugas ruang sarpras memverifikasi pengajuan. Saat disetujui, stok otomatis terpotong dan alat diambil.</p>
                    </li>

                    <li class="workflow-step-card" tabindex="0" data-step="4" onclick="activateStep(4)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();activateStep(4);}">
                        <div class="step-badge-row">
                            <span class="step-number-tag">Tahap 04</span>
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M4.5 12C4.5 7.86 7.86 4.5 12 4.5C15.1 4.5 17.76 6.38 18.9 9.06" stroke="#059669" stroke-width="2" stroke-linecap="round"/>
                                <path d="M19.5 12C19.5 16.14 16.14 19.5 12 19.5C8.9 19.5 6.24 17.62 5.1 14.94" stroke="#059669" stroke-width="2" stroke-linecap="round"/>
                                <path d="M15.5 9.2H19.3V5.4M8.5 14.8H4.7V18.6" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <h3 class="feature-card-title">Pengembalian Tuntas</h3>
                        <p class="feature-card-desc">Kembalikan alat tepat jadwal ke petugas sarpras untuk pemeriksaan kondisi fisik dan pemulihan stok.</p>
                    </li>
                </ol>

                <div class="workflow-live-banner" role="status" aria-live="polite">
                    <span style="font-size: 0.91rem; font-weight: 700; color: var(--navy);" id="stepDetailOutput">
                        Tahap 01 aktif: Siswa atau guru mengecek ketersediaan unit peralatan pada katalog sebelum mengisi pengajuan.
                    </span>
                    <span style="font-size: 0.81rem; font-weight: 600; color: var(--text-muted);">Klik kartu tahap di atas untuk membaca detail prosedur</span>
                </div>
            </div>
        </section>

        <!-- ORGANIC WAVE TRANSITION 3B: Soft Sky Workflow -> White Role Portal -->
        <div class="wave-transition" style="background-color: #EEF5FF;" aria-hidden="true">
            <svg viewBox="0 0 1440 96" preserveAspectRatio="none">
                <path fill="#DBEAFE" fill-opacity="0.6" d="M0,26 C380,92 860,6 1440,58 L1440,96 L0,96 Z"></path>
                <path fill="#FFFFFF" d="M0,58 C420,104 980,18 1440,68 L1440,96 L0,96 Z"></path>
            </svg>
        </div>

        <!-- 6. PEMBAGIAN AKSES PENGGUNA (ENTERPRISE ROLE PORTAL) -->
        <section class="section-roles" id="hak-akses">
            <div class="container-xl reveal-up">
                <div class="roles-editorial-banner">
                    <div>
                        <span class="editorial-overline">Peran &amp; Hak Akses</span>
                        <h2 class="section-title">Pembagian Akses Sesuai Tugas di Sekolah</h2>
                        <p class="section-subtitle" style="color: var(--text-body); max-width: 52ch;">
                            Setiap akun langsung diarahkan secara otomatis ke ruang kerja masing-masing begitu berhasil masuk ke dalam sistem.
                        </p>
                    </div>
                    <div class="roles-banner-art">
                        <img src="{{ asset('images/roles-sekolah-3d.jpg') }}"
                             alt="Ilustrasi 3D tiga peran pengguna: Siswa dan Guru Peminjam, Petugas Sarpras, serta Administrator Sistem"
                             width="560"
                             height="315"
                             loading="lazy">
                    </div>
                </div>

                <div class="roles-cards-grid">
                    <!-- Role 1: Peminjam (Siswa & Guru) -->
                    <article class="role-portal-card is-blue">
                        <div>
                            <div class="role-card-header">
                                <span class="role-icon-badge" style="background-color: #EFF6FF; color: #2563EB; border: 1px solid #DBEAFE;" aria-hidden="true">
                                    <svg width="25" height="25" viewBox="0 0 24 24" fill="none">
                                        <path d="M3 9L12 4L21 9L12 14L3 9Z" fill="#DBEAFE" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M6.5 11.2V16.2C6.5 18.1 9 19.8 12 19.8C15 19.8 17.5 18.1 17.5 16.2V11.2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                </span>
                                <div>
                                    <span class="role-eyebrow" style="color: #1D4ED8;">Warga Sekolah</span>
                                    <h3 class="role-name">Peminjam (Siswa &amp; Guru)</h3>
                                </div>
                            </div>

                            <p class="role-desc">
                                Digunakan oleh siswa dan bapak/ibu guru SMK Telekomunikasi DU saat meminjam peralatan KBM, praktikum kejuruan, laboratorium, maupun kegiatan ekstrakurikuler.
                            </p>

                            <ul class="role-perm-list">
                                <li>
                                    <span class="perm-check" style="background-color: #EFF6FF; color: #2563EB;" aria-hidden="true">
                                        <svg width="13" height="13" viewBox="0 0 20 20" fill="none"><path d="M4.5 10.5L8.2 14.2L15.5 6.8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </span>
                                    <span>Mencari ketersediaan alat per kategori dan ruangan</span>
                                </li>
                                <li>
                                    <span class="perm-check" style="background-color: #EFF6FF; color: #2563EB;" aria-hidden="true">
                                        <svg width="13" height="13" viewBox="0 0 20 20" fill="none"><path d="M4.5 10.5L8.2 14.2L15.5 6.8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </span>
                                    <span>Mengajukan jadwal peminjaman secara daring</span>
                                </li>
                                <li>
                                    <span class="perm-check" style="background-color: #EFF6FF; color: #2563EB;" aria-hidden="true">
                                        <svg width="13" height="13" viewBox="0 0 20 20" fill="none"><path d="M4.5 10.5L8.2 14.2L15.5 6.8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </span>
                                    <span>Memantau tenggat kembali dan riwayat pinjaman</span>
                                </li>
                            </ul>
                        </div>

                        <a href="{{ route('login', ['role' => 'peminjam']) }}" class="btn-role-blue">
                            <span>Masuk sebagai Peminjam</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M5 12H19M13 6L19 12L13 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </article>

                    <!-- Role 2: Petugas Sarpras -->
                    <article class="role-portal-card is-emerald">
                        <div>
                            <div class="role-card-header">
                                <span class="role-icon-badge" style="background-color: #ECFDF5; color: #059669; border: 1px solid #A7F3D0;" aria-hidden="true">
                                    <svg width="25" height="25" viewBox="0 0 24 24" fill="none">
                                        <rect x="5" y="3.5" width="14" height="17" rx="2.5" fill="#D1FAE5" stroke="currentColor" stroke-width="2"/>
                                        <path d="M9 12.2L11.2 14.4L15.4 9.8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <div>
                                    <span class="role-eyebrow" style="color: #065F46;">Operasional Ruang Sarpras</span>
                                    <h3 class="role-name">Petugas Sarpras</h3>
                                </div>
                            </div>

                            <p class="role-desc">
                                Menyetujui atau menolak permohonan peminjaman masuk, memeriksa fisik barang saat kembali, serta mencetak dokumen laporan penggunaan berkala.
                            </p>

                            <ul class="role-perm-list">
                                <li>
                                    <span class="perm-check" style="background-color: #ECFDF5; color: #059669;" aria-hidden="true">
                                        <svg width="13" height="13" viewBox="0 0 20 20" fill="none"><path d="M4.5 10.5L8.2 14.2L15.5 6.8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </span>
                                    <span>Verifikasi dan persetujuan permohonan pinjam</span>
                                </li>
                                <li>
                                    <span class="perm-check" style="background-color: #ECFDF5; color: #059669;" aria-hidden="true">
                                        <svg width="13" height="13" viewBox="0 0 20 20" fill="none"><path d="M4.5 10.5L8.2 14.2L15.5 6.8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </span>
                                    <span>Proses pengembalian fisik dan hitung denda otomatis</span>
                                </li>
                                <li>
                                    <span class="perm-check" style="background-color: #ECFDF5; color: #059669;" aria-hidden="true">
                                        <svg width="13" height="13" viewBox="0 0 20 20" fill="none"><path d="M4.5 10.5L8.2 14.2L15.5 6.8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </span>
                                    <span>Cetak laporan resmi ber-kop SMK Telekomunikasi DU</span>
                                </li>
                            </ul>
                        </div>

                        <a href="{{ route('login', ['role' => 'petugas']) }}" class="btn-role-emerald">
                            <span>Masuk sebagai Petugas</span>
                        </a>
                    </article>

                    <!-- Role 3: Administrator -->
                    <article class="role-portal-card is-amber">
                        <div>
                            <div class="role-card-header">
                                <span class="role-icon-badge" style="background-color: #FFFBEB; color: #B45309; border: 1px solid #FDE68A;" aria-hidden="true">
                                    <svg width="25" height="25" viewBox="0 0 24 24" fill="none">
                                        <path d="M12 3.5L19.5 7V12.5C19.5 16.9 16.3 20.3 12 21.5C7.7 20.3 4.5 16.9 4.5 12.5V7L12 3.5Z" fill="#FEF3C7" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="2"/>
                                    </svg>
                                </span>
                                <div>
                                    <span class="role-eyebrow" style="color: #92400E;">Pengelola Master Sistem</span>
                                    <h3 class="role-name">Administrator</h3>
                                </div>
                            </div>

                            <p class="role-desc">
                                Mengelola keseluruhan data master peralatan sekolah, kapasitas stok unit, kategori ruang penyimpanan, serta hak akses akun seluruh pengguna.
                            </p>

                            <ul class="role-perm-list">
                                <li>
                                    <span class="perm-check" style="background-color: #FFFBEB; color: #B45309;" aria-hidden="true">
                                        <svg width="13" height="13" viewBox="0 0 20 20" fill="none"><path d="M4.5 10.5L8.2 14.2L15.5 6.8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </span>
                                    <span>Kelola data master alat, stok, dan tarif denda</span>
                                </li>
                                <li>
                                    <span class="perm-check" style="background-color: #FFFBEB; color: #B45309;" aria-hidden="true">
                                        <svg width="13" height="13" viewBox="0 0 20 20" fill="none"><path d="M4.5 10.5L8.2 14.2L15.5 6.8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </span>
                                    <span>Atur kategori ruang dan manajemen akun pengguna</span>
                                </li>
                                <li>
                                    <span class="perm-check" style="background-color: #FFFBEB; color: #B45309;" aria-hidden="true">
                                        <svg width="13" height="13" viewBox="0 0 20 20" fill="none"><path d="M4.5 10.5L8.2 14.2L15.5 6.8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </span>
                                    <span>Pantau seluruh transaksi dan log audit sistem</span>
                                </li>
                            </ul>
                        </div>

                        <a href="{{ route('login', ['role' => 'admin']) }}" class="btn-role-amber">
                            <span>Masuk sebagai Admin</span>
                        </a>
                    </article>
                </div>
            </div>
        </section>

        <!-- 7. KATALOG INVENTARIS ALAT -->
        <section class="section-catalog" id="katalog">
            <div class="container-xl reveal-up">
                <div class="catalog-hero-banner">
                    <div>
                        <span class="editorial-overline">Katalog Inventaris</span>
                        <h2 class="section-title">Daftar Inventaris Alat Sekolah</h2>
                        <p class="section-subtitle" style="color: var(--text-body); max-width: 52ch;">
                            Temukan informasi lengkap mengenai peralatan belajar, laboratorium, olahraga, dan kesenian beserta lokasi ruang penyimpanan, stok tersedia, kondisi barang, dan tarif denda harian.
                        </p>
                    </div>
                    <div class="catalog-banner-art">
                        <img src="{{ asset('images/katalog-banner-3d.jpg') }}"
                             alt="Ilustrasi 3D peralatan inventaris sekolah meliputi laptop, proyektor, headphone, mikroskop, dan bola basket"
                             width="560"
                             height="315"
                             loading="lazy">
                    </div>
                </div>

                <!-- Search, Room Filter, Availability Filter & View Mode Toolbar -->
                <div class="catalog-filter-bar" role="search" aria-label="Pencarian dan penyaringan katalog alat">
                    <div class="search-box-modern">
                        <svg class="search-box-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2.2"/>
                            <path d="M16.5 16.5L20.5 20.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                        </svg>
                        <label for="catalogSearchInput" class="skip-link">Cari nama alat, kode, kategori, atau ruangan</label>
                        <input type="search"
                               id="catalogSearchInput"
                               class="search-input-modern"
                               placeholder="Cari nama alat, kode inventaris, atau ruang..."
                               oninput="applyCatalogFilters()">
                    </div>

                    <div>
                        <label for="filterRuanganSelect" class="skip-link">Filter Ruangan Penyimpanan</label>
                        <select id="filterRuanganSelect" class="select-modern" onchange="applyCatalogFilters()">
                            <option value="all">Semua Ruangan</option>
                            @foreach ($ruanganList ?? \App\Models\Alat::daftarRuangan() as $ruang)
                                <option value="{{ strtolower($ruang) }}">{{ $ruang }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="filterAvailSelect" class="skip-link">Filter Status Ketersediaan</label>
                        <select id="filterAvailSelect" class="select-modern" onchange="applyCatalogFilters()">
                            <option value="all">Semua Ketersediaan</option>
                            <option value="ready">Tersedia (Siap Pinjam)</option>
                            <option value="empty">Stok Sedang Dipinjam</option>
                        </select>
                    </div>

                    <div class="view-mode-switch" role="group" aria-label="Tampilan katalog">
                        <button type="button" id="btnViewGrid" class="view-mode-btn is-active" aria-label="Tampilan kartu grid" title="Tampilan Kartu Grid" onclick="switchCatalogView('grid')">
                            <svg width="17" height="17" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <rect x="2.5" y="2.5" width="6" height="6" rx="1.5" stroke="currentColor" stroke-width="2"/>
                                <rect x="11.5" y="2.5" width="6" height="6" rx="1.5" stroke="currentColor" stroke-width="2"/>
                                <rect x="2.5" y="11.5" width="6" height="6" rx="1.5" stroke="currentColor" stroke-width="2"/>
                                <rect x="11.5" y="11.5" width="6" height="6" rx="1.5" stroke="currentColor" stroke-width="2"/>
                            </svg>
                        </button>
                        <button type="button" id="btnViewTable" class="view-mode-btn" aria-label="Tampilan daftar tabel" title="Tampilan Daftar Tabel" onclick="switchCatalogView('table')">
                            <svg width="17" height="17" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M3 5H17M3 10H17M3 15H17" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- 2-Column Catalog Workspace -->
                <div class="catalog-workspace">
                    <!-- Left Category Filter Sidebar -->
                    <aside class="catalog-sidebar" aria-label="Filter Kategori Alat">
                        <h3 class="sidebar-heading">Filter Kategori</h3>
                        <div class="cat-filter-list" id="categoryFilterGroup">
                            <button type="button" class="cat-filter-btn is-active" data-category="all" onclick="selectCategoryFilter('all', this)">
                                <span style="display: inline-flex; align-items: center; gap: 0.55rem; min-width: 0; overflow: hidden;">
                                    <span class="cat-radio-dot" aria-hidden="true"></span>
                                    <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">Semua Kategori</span>
                                </span>
                                <span class="cat-count-pill">{{ $featuredAlat->count() }}</span>
                            </button>

                            @foreach ($kategoriList as $kat)
                                <button type="button"
                                        class="cat-filter-btn"
                                        data-category="{{ strtolower($kat->nama_kategori) }}"
                                        onclick="selectCategoryFilter('{{ strtolower($kat->nama_kategori) }}', this)">
                                    <span style="display: inline-flex; align-items: center; gap: 0.55rem; min-width: 0; overflow: hidden;">
                                        <span class="cat-radio-dot" aria-hidden="true"></span>
                                        <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $kat->nama_kategori }}</span>
                                    </span>
                                    <span class="cat-count-pill">{{ $kat->alat_count ?? $featuredAlat->where('id_kategori', $kat->id_kategori)->count() }}</span>
                                </button>
                            @endforeach
                        </div>

                        <div style="margin-top: 1.1rem; padding-top: 0.95rem; border-top: 1px solid var(--border-soft);">
                            <button type="button" class="btn-editorial-secondary" style="width: 100%; min-height: 44px; font-size: 0.84rem;" onclick="resetCatalogFilter()">
                                Reset Semua Filter
                            </button>
                        </div>
                    </aside>

                    <!-- Right Product Results Area -->
                    <div>
                        <div class="catalog-meta-strip" aria-live="polite">
                            <span id="catalogCountLabel">Menampilkan <strong>{{ $featuredAlat->count() }}</strong> dari {{ $featuredAlat->count() }} peralatan sekolah</span>
                            <span>Pengambilan Fisik: Ruang Sarpras SMK Telekomunikasi DU</span>
                        </div>

                        <!-- GRID VIEW -->
                        <div class="product-grid" id="catalogGridView">
                            @forelse ($featuredAlat as $alat)
                                @php
                                    $ruangAlat = $alat->ruangan;
                                    $isReady = $alat->stok_tersedia > 0;
                                @endphp
                                <article class="product-card catalog-item-node"
                                         data-search="{{ strtolower($alat->nama_alat . ' ' . $alat->kode_alat . ' ' . ($alat->kategori->nama_kategori ?? '') . ' ' . $ruangAlat) }}"
                                         data-category="{{ strtolower($alat->kategori->nama_kategori ?? '') }}"
                                         data-room="{{ strtolower($ruangAlat) }}"
                                         data-avail="{{ $isReady ? 'ready' : 'empty' }}">
                                    <div class="product-media">
                                        <img src="{{ $alat->image_url }}"
                                             alt="{{ $alat->nama_alat }}"
                                             width="480"
                                             height="315"
                                             loading="lazy"
                                             class="product-img">
                                        <span class="badge-avail {{ $isReady ? 'is-ready' : 'is-empty' }}">
                                            {{ $isReady ? 'Tersedia' : 'Stok Habis' }}
                                        </span>
                                        <span class="badge-code-chip">{{ $alat->kode_alat }}</span>
                                    </div>

                                    <div class="product-body">
                                        <div class="product-room-tag">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="M12 21C16 16.8 18.5 13.4 18.5 9.8C18.5 6.2 15.6 3.5 12 3.5C8.4 3.5 5.5 6.2 5.5 9.8C5.5 13.4 8 16.8 12 21Z" stroke="currentColor" stroke-width="2"/>
                                                <circle cx="12" cy="9.8" r="2.2" stroke="currentColor" stroke-width="2"/>
                                            </svg>
                                            <span>{{ $ruangAlat }}</span>
                                        </div>

                                        <h3 class="product-title">{{ $alat->nama_alat }}</h3>

                                        <div class="product-specs-box">
                                            <div class="spec-line">
                                                <span class="spec-k">Stok Tersedia</span>
                                                <span class="spec-v" style="font-family: var(--font-mono);">{{ $alat->stok_tersedia }} / {{ $alat->stok_total }} Unit</span>
                                            </div>
                                            <div class="spec-line">
                                                <span class="spec-k">Kondisi Barang</span>
                                                <span class="spec-v" style="{{ $alat->kondisi === 'Baik' ? 'color: #065F46;' : 'color: #92400E;' }}">{{ $alat->kondisi }}</span>
                                            </div>
                                            <div class="spec-line">
                                                <span class="spec-k">Denda Harian</span>
                                                <span class="spec-v" style="font-family: var(--font-mono); color: #991B1B;">Rp {{ number_format($alat->denda_per_hari, 0, ',', '.') }}/hari</span>
                                            </div>
                                        </div>

                                        <div class="product-footer-row">
                                            <span class="cat-pill-soft" title="{{ $alat->kategori->nama_kategori ?? 'Umum' }}">
                                                {{ $alat->kategori->nama_kategori ?? 'Umum' }}
                                            </span>

                                            @auth
                                                @if (Auth::user()->role === 'peminjam')
                                                    @if ($isReady)
                                                        <a href="{{ route('peminjam.pinjam.create', ['id_alat' => $alat->id_alat]) }}" class="btn-borrow-card">
                                                            <span>Pinjam</span>
                                                        </a>
                                                    @else
                                                        <span class="status-chip err">Dipinjam</span>
                                                    @endif
                                                @else
                                                    <a href="{{ route(Auth::user()->role . '.dashboard') }}" class="btn-borrow-card">
                                                        <span>Kelola</span>
                                                    </a>
                                                @endif
                                            @else
                                                @if ($isReady)
                                                    <a href="{{ route('login', ['role' => 'peminjam']) }}" class="btn-borrow-card">
                                                        <span>Pinjam Alat</span>
                                                    </a>
                                                @else
                                                    <span class="status-chip err">Sedang Habis</span>
                                                @endif
                                            @endauth
                                        </div>
                                    </div>
                                </article>
                            @empty
                                <div class="empty-catalog-state" style="grid-column: 1 / -1;">
                                    <h3 style="font-size: 1.15rem; margin-bottom: 0.35rem;">Belum Ada Peralatan Terdaftar</h3>
                                    <p style="color: var(--text-muted); margin-bottom: 1rem;">Administrator belum menambahkan data peralatan ke dalam katalog sekolah.</p>
                                    <a href="{{ route('login', ['role' => 'admin']) }}" class="btn-editorial-primary">Masuk sebagai Admin</a>
                                </div>
                            @endforelse
                        </div>

                        <!-- TABLE VIEW -->
                        <div class="catalog-table-card is-hidden" id="catalogTableView">
                            <table class="saas-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Alat &amp; Kode</th>
                                        <th scope="col">Kategori &amp; Ruangan</th>
                                        <th scope="col">Stok</th>
                                        <th scope="col">Kondisi</th>
                                        <th scope="col">Denda Harian</th>
                                        <th scope="col">Status</th>
                                        <th scope="col" style="text-align: right;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($featuredAlat as $alat)
                                        @php
                                            $ruangRow = $alat->ruangan;
                                            $readyRow = $alat->stok_tersedia > 0;
                                        @endphp
                                        <tr class="catalog-table-row"
                                            data-search="{{ strtolower($alat->nama_alat . ' ' . $alat->kode_alat . ' ' . ($alat->kategori->nama_kategori ?? '') . ' ' . $ruangRow) }}"
                                            data-category="{{ strtolower($alat->kategori->nama_kategori ?? '') }}"
                                            data-room="{{ strtolower($ruangRow) }}"
                                            data-avail="{{ $readyRow ? 'ready' : 'empty' }}">
                                            <td>
                                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                                    <img src="{{ $alat->image_url }}" alt="{{ $alat->nama_alat }}" width="52" height="40" loading="lazy" style="width: 52px; height: 40px; border-radius: 8px; object-fit: cover; border: 1px solid var(--border);">
                                                    <div>
                                                        <div style="font-weight: 800; color: var(--navy);">{{ $alat->nama_alat }}</div>
                                                        <div style="font-family: var(--font-mono); font-size: 0.75rem; color: var(--primary);">{{ $alat->kode_alat }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div style="font-weight: 700; color: var(--navy);">{{ $alat->kategori->nama_kategori ?? 'Umum' }}</div>
                                                <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $ruangRow }}</div>
                                            </td>
                                            <td style="font-family: var(--font-mono); font-weight: 700;">{{ $alat->stok_tersedia }} / {{ $alat->stok_total }}</td>
                                            <td>
                                                <span class="status-chip {{ $alat->kondisi === 'Baik' ? 'ok' : 'warn' }}">{{ $alat->kondisi }}</span>
                                            </td>
                                            <td style="font-family: var(--font-mono); font-weight: 700; color: #991B1B;">Rp {{ number_format($alat->denda_per_hari, 0, ',', '.') }}</td>
                                            <td>
                                                <span class="status-chip {{ $readyRow ? 'ok' : 'err' }}">{{ $readyRow ? 'Tersedia' : 'Habis' }}</span>
                                            </td>
                                            <td style="text-align: right;">
                                                @auth
                                                    @if (Auth::user()->role === 'peminjam')
                                                        @if ($readyRow)
                                                            <a href="{{ route('peminjam.pinjam.create', ['id_alat' => $alat->id_alat]) }}" class="btn-borrow-card" style="min-height: 38px; padding: 0.35rem 0.85rem;">Pinjam</a>
                                                        @else
                                                            <span class="status-chip err">Habis</span>
                                                        @endif
                                                    @else
                                                        <a href="{{ route(Auth::user()->role . '.dashboard') }}" class="btn-borrow-card" style="min-height: 38px; padding: 0.35rem 0.85rem;">Kelola</a>
                                                    @endif
                                                @else
                                                    <a href="{{ route('login', ['role' => 'peminjam']) }}" class="btn-borrow-card" style="min-height: 38px; padding: 0.35rem 0.85rem;">Pinjam</a>
                                                @endauth
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Dynamic Empty Search State -->
                        <div class="empty-catalog-state is-hidden" id="catalogEmptySearch" role="status">
                            <div style="width: 52px; height: 52px; border-radius: 14px; background-color: var(--primary-soft); color: var(--primary); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 0.85rem;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2.2"/>
                                    <path d="M16.5 16.5L20.5 20.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                                </svg>
                            </div>
                            <h3 style="font-size: 1.15rem; margin-bottom: 0.35rem;">Tidak Ada Alat yang Sesuai Filter</h3>
                            <p style="color: var(--text-muted); font-size: 0.92rem; max-width: 44ch; margin: 0 auto 1.15rem auto;">
                                Coba gunakan kata kunci pencarian lain atau atur ulang filter kategori, ruangan, dan ketersediaan.
                            </p>
                            <button type="button" class="btn-editorial-primary" onclick="resetCatalogFilter()">Tampilkan Semua Peralatan</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- ORGANIC WAVE TRANSITION 4: Catalog Canvas (#F8FAFC) -> Institutional Navy Footer (#0F172A) -->
    <div class="wave-transition is-tall footer-wave-wrap" aria-hidden="true">
        <svg viewBox="0 0 1440 136" preserveAspectRatio="none">
            <path fill="#DBEAFE" fill-opacity="0.72" d="M0,28 C310,96 740,8 1140,54 C1285,70 1380,62 1440,42 L1440,136 L0,136 Z"></path>
            <path fill="#1E3A8A" fill-opacity="0.18" d="M0,66 C290,18 760,112 1190,48 C1310,30 1390,40 1440,56 L1440,136 L0,136 Z"></path>
            <path fill="#0F172A" d="M0,84 C360,130 810,36 1210,76 C1320,87 1395,94 1440,82 L1440,136 L0,136 Z"></path>
        </svg>
    </div>

    <!-- 8. PROFESSIONAL INSTITUTIONAL FOOTER -->
    <footer class="site-footer">
        <div class="container-xl">
            <div class="footer-grid">
                <div>
                    <a href="#beranda" class="brand-lockup" style="color: #FFFFFF;">
                        <img src="{{ asset('images/logo-sarpras.svg') }}" alt="" width="40" height="40" class="brand-logo">
                        <span>
                            <span class="brand-title" style="color: #FFFFFF;">Peminjaman Alat</span>
                            <span class="brand-subtitle" style="color: #93C5FD;">SMK Telekomunikasi DU</span>
                        </span>
                    </a>
                    <p class="footer-desc">
                        Portal resmi Unit Layanan Sarana, Prasarana, dan Laboratorium SMK Telekomunikasi Darul 'Ulum. Kompleks Pondok Pesantren Darul 'Ulum Peterongan, Jombang, Jawa Timur.
                    </p>
                </div>

                <div>
                    <h3 class="footer-heading">Navigasi Halaman</h3>
                    <ul class="footer-links">
                        <li><a href="#beranda">Beranda Utama</a></li>
                        <li><a href="#keunggulan">Keunggulan Sistem</a></li>
                        <li><a href="#cara-pinjam">Alur Peminjaman</a></li>
                        <li><a href="#katalog">Katalog Alat Sekolah</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="footer-heading">Akses Pengguna</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('login', ['role' => 'peminjam']) }}">Portal Siswa &amp; Guru</a></li>
                        <li><a href="{{ route('login', ['role' => 'petugas']) }}">Portal Petugas Sarpras</a></li>
                        <li><a href="{{ route('login', ['role' => 'admin']) }}">Portal Administrator</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="footer-heading">Ruang Inventaris</h3>
                    <ul class="footer-links">
                        <li><a href="#katalog" onclick="quickFilterRoom('ruang multimedia & kelas')">Ruang Multimedia &amp; Kelas</a></li>
                        <li><a href="#katalog" onclick="quickFilterRoom('laboratorium ipa & sains')">Laboratorium IPA &amp; Sains</a></li>
                        <li><a href="#katalog" onclick="quickFilterRoom('gudang olahraga & lapangan')">Gudang Olahraga</a></li>
                        <li><a href="#katalog" onclick="quickFilterRoom('aula & ruang kesenian')">Aula &amp; Ruang Kesenian</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <span>Hak Cipta &copy; {{ date('Y') }} Peminjaman Alat SMK Telekomunikasi DU.</span>
                <span>Layanan Ruang Sarpras mengikuti jam kegiatan belajar mengajar aktif sekolah.</span>
            </div>
        </div>
    </footer>

    <script>
        let currentCategory = 'all';
        const totalCatalogItems = {{ $featuredAlat->count() }};
        let calcQty = 1;
        let calcDays = 0;

        const stepDescriptions = {
            1: 'Tahap 01 aktif: Siswa atau guru mengecek ketersediaan unit peralatan pada katalog sebelum mengisi pengajuan.',
            2: 'Tahap 02 aktif: Peminjam menentukan jumlah unit, tanggal pinjam, batas tanggal kembali, serta keperluan kelas.',
            3: 'Tahap 03 aktif: Petugas sarpras menyetujui pengajuan, Trigger SQL memotong stok otomatis, dan barang siap diambil.',
            4: 'Tahap 04 aktif: Barang diserahkan kembali ke ruang sarpras, diperiksa kondisinya, dan saldo stok kembali pulih.'
        };

        // Mobile Drawer Navigation
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileDrawer = document.getElementById('mobileDrawer');

        if (mobileMenuBtn && mobileDrawer) {
            mobileMenuBtn.addEventListener('click', () => {
                const expanded = mobileMenuBtn.getAttribute('aria-expanded') === 'true';
                mobileMenuBtn.setAttribute('aria-expanded', String(!expanded));
                mobileDrawer.classList.toggle('is-open', !expanded);
            });

            document.querySelectorAll('.mobile-nav-link').forEach(link => {
                link.addEventListener('click', () => {
                    mobileMenuBtn.setAttribute('aria-expanded', 'false');
                    mobileDrawer.classList.remove('is-open');
                });
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && mobileDrawer.classList.contains('is-open')) {
                    mobileMenuBtn.setAttribute('aria-expanded', 'false');
                    mobileDrawer.classList.remove('is-open');
                    mobileMenuBtn.focus();
                }
            });
        }

        function focusCatalogSearch() {
            const katalog = document.getElementById('katalog');
            const input = document.getElementById('catalogSearchInput');
            if (katalog) katalog.scrollIntoView({ behavior: 'smooth' });
            if (input) setTimeout(() => input.focus({ preventScroll: true }), 420);
        }

        // Workbench Tabs & Simulators
        function switchWorkbenchTab(key) {
            ['stok', 'denda'].forEach(id => {
                const btn = document.getElementById('tab-' + id);
                const pane = document.getElementById('pane-' + id);
                const active = id === key;
                if (btn) btn.setAttribute('aria-selected', String(active));
                if (pane) pane.classList.toggle('is-active', active);
            });
        }

        function toggleSimBorrow(idx, btnEl) {
            const row = document.querySelector(`[data-sim-row="${idx}"]`);
            if (!row) return;
            const origAvail = parseInt(row.getAttribute('data-orig-avail') || '1', 10);
            const origTotal = parseInt(row.getAttribute('data-orig-total') || '1', 10);
            const isBorrowed = btnEl.classList.toggle('is-borrowed');
            const currentAvail = isBorrowed ? Math.max(origAvail - 1, 0) : origAvail;
            const ratio = Math.min(Math.max(currentAvail / origTotal, 0), 1);

            const bar = document.getElementById('simBar' + idx);
            const count = document.getElementById('simCount' + idx);
            if (bar) bar.style.transform = `scaleX(${ratio.toFixed(3)})`;
            if (count) count.textContent = `${currentAvail}/${origTotal}`;
            btnEl.textContent = isBorrowed ? 'Kembalikan' : 'Uji Pinjam';
        }

        function stepCalc(type, delta) {
            if (type === 'qty') {
                calcQty = Math.min(Math.max(calcQty + delta, 1), 10);
                const qEl = document.getElementById('calcQtyLabel');
                if (qEl) qEl.textContent = `${calcQty} Unit`;
            } else {
                calcDays = Math.min(Math.max(calcDays + delta, 0), 14);
                const dEl = document.getElementById('calcDaysLabel');
                if (dEl) dEl.textContent = `${calcDays} Hari`;
            }
            recalcFine();
        }

        function recalcFine() {
            const sel = document.getElementById('calcSelectAlat');
            const rate = sel ? parseInt(sel.value || '0', 10) : 0;
            const total = calcDays * rate * calcQty;
            const out = document.getElementById('calcTotalOutput');
            const badge = document.getElementById('calcStatusBadge');

            if (out) out.textContent = 'Rp ' + total.toLocaleString('id-ID');
            if (badge) {
                if (calcDays === 0) {
                    badge.className = 'status-chip ok';
                    badge.textContent = 'Tepat Waktu (Bebas Denda)';
                } else {
                    badge.className = 'status-chip warn';
                    badge.textContent = `Terlambat ${calcDays} Hari`;
                }
            }
        }

        function activateStep(stepNum) {
            document.querySelectorAll('.workflow-step-card').forEach(card => {
                card.classList.toggle('is-current', Number(card.getAttribute('data-step')) === stepNum);
            });
            const fill = document.getElementById('stepsProgressFill');
            if (fill) fill.style.transform = `scaleX(${stepNum * 0.25})`;
            const out = document.getElementById('stepDetailOutput');
            if (out && stepDescriptions[stepNum]) out.textContent = stepDescriptions[stepNum];
        }

        // Multi-Filter Catalog Logic (Search + Category + Room + Availability + Loading Feedback)
        function selectCategoryFilter(category, btnEl) {
            currentCategory = category;
            document.querySelectorAll('#categoryFilterGroup .cat-filter-btn').forEach(btn => {
                btn.classList.toggle('is-active', btn === btnEl);
            });
            applyCatalogFilters();
        }

        function quickFilterRoom(roomLower) {
            const roomSel = document.getElementById('filterRuanganSelect');
            if (roomSel) {
                roomSel.value = roomLower;
                applyCatalogFilters();
            }
        }

        function resetCatalogFilter() {
            const searchEl = document.getElementById('catalogSearchInput');
            const roomEl = document.getElementById('filterRuanganSelect');
            const availEl = document.getElementById('filterAvailSelect');
            if (searchEl) searchEl.value = '';
            if (roomEl) roomEl.value = 'all';
            if (availEl) availEl.value = 'all';
            const allBtn = document.querySelector('#categoryFilterGroup .cat-filter-btn[data-category="all"]');
            selectCategoryFilter('all', allBtn);
        }

        function applyCatalogFilters() {
            const searchVal = (document.getElementById('catalogSearchInput')?.value || '').toLowerCase().trim();
            const roomVal = (document.getElementById('filterRuanganSelect')?.value || 'all').toLowerCase();
            const availVal = (document.getElementById('filterAvailSelect')?.value || 'all').toLowerCase();
            const gridEl = document.getElementById('catalogGridView');

            if (gridEl) gridEl.classList.add('is-filtering');

            let visibleCount = 0;

            document.querySelectorAll('.catalog-item-node').forEach(card => {
                const text = card.getAttribute('data-search') || '';
                const cat = card.getAttribute('data-category') || '';
                const room = card.getAttribute('data-room') || '';
                const avail = card.getAttribute('data-avail') || '';

                const match = (!searchVal || text.includes(searchVal))
                    && (currentCategory === 'all' || cat === currentCategory)
                    && (roomVal === 'all' || room === roomVal)
                    && (availVal === 'all' || avail === availVal);

                if (match) {
                    card.classList.remove('is-hidden', 'card-pop');
                    void card.offsetWidth;
                    card.style.animationDelay = `${Math.min(visibleCount * 22, 160)}ms`;
                    card.classList.add('card-pop');
                    visibleCount++;
                } else {
                    card.classList.add('is-hidden');
                }
            });

            document.querySelectorAll('.catalog-table-row').forEach(row => {
                const text = row.getAttribute('data-search') || '';
                const cat = row.getAttribute('data-category') || '';
                const room = row.getAttribute('data-room') || '';
                const avail = row.getAttribute('data-avail') || '';

                const match = (!searchVal || text.includes(searchVal))
                    && (currentCategory === 'all' || cat === currentCategory)
                    && (roomVal === 'all' || room === roomVal)
                    && (availVal === 'all' || avail === availVal);

                row.classList.toggle('is-hidden', !match);
            });

            if (gridEl) {
                requestAnimationFrame(() => gridEl.classList.remove('is-filtering'));
            }

            const countLabel = document.getElementById('catalogCountLabel');
            if (countLabel) {
                countLabel.innerHTML = `Menampilkan <strong>${visibleCount}</strong> dari ${totalCatalogItems} peralatan sekolah`;
            }

            const emptyBox = document.getElementById('catalogEmptySearch');
            if (emptyBox && totalCatalogItems > 0) {
                emptyBox.classList.toggle('is-hidden', visibleCount > 0);
            }
        }

        function switchCatalogView(mode) {
            const gridEl = document.getElementById('catalogGridView');
            const tableEl = document.getElementById('catalogTableView');
            const btnGrid = document.getElementById('btnViewGrid');
            const btnTable = document.getElementById('btnViewTable');

            if (mode === 'table') {
                gridEl.classList.add('is-hidden');
                tableEl.classList.remove('is-hidden');
                btnTable.classList.add('is-active');
                btnGrid.classList.remove('is-active');
            } else {
                tableEl.classList.add('is-hidden');
                gridEl.classList.remove('is-hidden');
                btnGrid.classList.add('is-active');
                btnTable.classList.remove('is-active');
            }
        }

        // Subtle Pointer Parallax on Frameless Hero Scene, Scroll Spy & Viewport Fade-In
        document.addEventListener('DOMContentLoaded', () => {
            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const stageWrap = document.getElementById('heroStageWrap');
            const parallaxNode = document.getElementById('heroParallaxNode');

            if (stageWrap && parallaxNode && !reducedMotion) {
                stageWrap.addEventListener('mousemove', (e) => {
                    const rect = stageWrap.getBoundingClientRect();
                    const dx = ((e.clientX - rect.left) / rect.width - 0.5) * 8;
                    const dy = ((e.clientY - rect.top) / rect.height - 0.5) * 6;
                    parallaxNode.style.setProperty('--tx', `${dx.toFixed(1)}px`);
                    parallaxNode.style.setProperty('--ty', `${dy.toFixed(1)}px`);
                });
                stageWrap.addEventListener('mouseleave', () => {
                    parallaxNode.style.setProperty('--tx', '0px');
                    parallaxNode.style.setProperty('--ty', '0px');
                });
            }

            const headerEl = document.getElementById('siteHeader');
            const sectionIds = ['beranda', 'keunggulan', 'cara-pinjam', 'hak-akses', 'katalog'];
            const sections = sectionIds.map(id => document.getElementById(id)).filter(Boolean);
            const navLinks = Array.from(document.querySelectorAll('#desktopNavMenu .nav-link-editorial'));

            let ticking = false;
            window.addEventListener('scroll', () => {
                if (ticking) return;
                ticking = true;
                requestAnimationFrame(() => {
                    const y = window.scrollY;
                    if (headerEl) headerEl.classList.toggle('is-scrolled', y > 16);

                    let currentId = 'beranda';
                    sections.forEach(sec => {
                        if (y + 180 >= sec.offsetTop) currentId = sec.id;
                    });
                    navLinks.forEach(link => {
                        link.classList.toggle('is-active', link.getAttribute('href') === '#' + currentId);
                    });
                    ticking = false;
                });
            }, { passive: true });

            if ('IntersectionObserver' in window && !reducedMotion) {
                const obs = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.08 });

                document.querySelectorAll('.reveal-up').forEach(el => obs.observe(el));

                document.querySelectorAll('[data-count]').forEach(el => {
                    const target = parseInt(el.getAttribute('data-count') || '0', 10);
                    if (target > 0) {
                        const start = performance.now();
                        const dur = 580;
                        const step = (now) => {
                            const p = Math.min((now - start) / dur, 1);
                            const eased = 1 - Math.pow(1 - p, 3);
                            el.textContent = String(Math.round(eased * target));
                            if (p < 1) requestAnimationFrame(step);
                        };
                        requestAnimationFrame(step);
                    }
                });
            } else {
                document.querySelectorAll('.reveal-up').forEach(el => el.classList.add('is-visible'));
            }
        });
    </script>
</body>
</html>
