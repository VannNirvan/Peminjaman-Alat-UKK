"use client";

import Link from "next/link";
import { useEffect, useMemo, useRef, useState } from "react";
import type { SessionUser } from "@/lib/auth";
import { DAFTAR_RUANGAN, formatRupiah } from "@/lib/helpers";

export interface LandingAlatItem {
  id_alat: number;
  kode_alat: string;
  nama_alat: string;
  stok_total: number;
  stok_tersedia: number;
  denda_per_hari: number;
  kondisi: string;
  nama_kategori: string;
  ruangan: string;
  image_url: string;
}

export interface LandingKategoriItem {
  id_kategori: number;
  nama_kategori: string;
  alat_count: number;
}

interface LandingClientProps {
  user: SessionUser | null;
  dbReady: boolean;
  stats: {
    totalAlat: number;
    unitAktif: number;
    totalKategori: number;
    totalSelesai: number;
    totalTersedia: number;
  };
  alatList: LandingAlatItem[];
  kategoriList: LandingKategoriItem[];
}

const STEP_DESCRIPTIONS: Record<number, string> = {
  1: "Tahap 01 aktif: Siswa atau guru mengecek ketersediaan unit peralatan pada katalog sebelum mengisi pengajuan.",
  2: "Tahap 02 aktif: Peminjam menentukan jumlah unit, tanggal pinjam, batas tanggal kembali, serta keperluan kelas.",
  3: "Tahap 03 aktif: Petugas sarpras menyetujui pengajuan, Trigger SQL memotong stok otomatis, dan barang siap diambil.",
  4: "Tahap 04 aktif: Barang diserahkan kembali ke ruang sarpras, diperiksa kondisinya, dan saldo stok kembali pulih.",
};

export function LandingClient({
  user,
  dbReady,
  stats,
  alatList,
  kategoriList,
}: LandingClientProps) {
  const [scrolled, setScrolled] = useState(false);
  const [activeNav, setActiveNav] = useState("beranda");
  const [mobileOpen, setMobileOpen] = useState(false);

  // Workbench interactive state
  const [wbTab, setWbTab] = useState<"stok" | "denda">("stok");
  const [borrowedSim, setBorrowedSim] = useState<Record<number, boolean>>({});
  const [calcRate, setCalcRate] = useState<number>(alatList[0]?.denda_per_hari ?? 15000);
  const [calcQty, setCalcQty] = useState(1);
  const [calcDays, setCalcDays] = useState(0);

  // Workflow step state
  const [activeStep, setActiveStep] = useState(1);

  // Catalog filter state
  const [searchTerm, setSearchTerm] = useState("");
  const [selectedCategory, setSelectedCategory] = useState("all");
  const [selectedRoom, setSelectedRoom] = useState("all");
  const [selectedAvail, setSelectedAvail] = useState("all");
  const [viewMode, setViewMode] = useState<"grid" | "table">("grid");

  const searchInputRef = useRef<HTMLInputElement>(null);

  useEffect(() => {
    const sectionIds = ["beranda", "keunggulan", "cara-pinjam", "hak-akses", "katalog"];
    const onScroll = () => {
      const y = window.scrollY;
      setScrolled(y > 16);
      let curr = "beranda";
      for (const id of sectionIds) {
        const el = document.getElementById(id);
        if (el && y + 180 >= el.offsetTop) curr = id;
      }
      setActiveNav(curr);
    };
    window.addEventListener("scroll", onScroll, { passive: true });
    const onKey = (e: KeyboardEvent) => {
      if (e.key === "Escape") setMobileOpen(false);
    };
    window.addEventListener("keydown", onKey);
    return () => {
      window.removeEventListener("scroll", onScroll);
      window.removeEventListener("keydown", onKey);
    };
  }, []);

  const filteredAlat = useMemo(() => {
    const q = searchTerm.toLowerCase().trim();
    return alatList.filter((item) => {
      const hay = `${item.nama_alat} ${item.kode_alat} ${item.nama_kategori} ${item.ruangan}`.toLowerCase();
      const ready = item.stok_tersedia > 0 ? "ready" : "empty";
      return (
        (!q || hay.includes(q)) &&
        (selectedCategory === "all" || item.nama_kategori.toLowerCase() === selectedCategory) &&
        (selectedRoom === "all" || item.ruangan.toLowerCase() === selectedRoom) &&
        (selectedAvail === "all" || ready === selectedAvail)
      );
    });
  }, [alatList, searchTerm, selectedCategory, selectedRoom, selectedAvail]);

  const calcTotal = calcDays * calcRate * calcQty;

  const focusCatalogSearch = () => {
    document.getElementById("katalog")?.scrollIntoView({ behavior: "smooth" });
    setTimeout(() => searchInputRef.current?.focus({ preventScroll: true }), 400);
  };

  const resetFilters = () => {
    setSearchTerm("");
    setSelectedCategory("all");
    setSelectedRoom("all");
    setSelectedAvail("all");
  };

  const dashboardHref = user ? `/${user.role}/dashboard` : "/login";

  return (
    <>
      <a href="#main-content" className="skip-link">
        Langsung ke konten utama
      </a>

      {!dbReady && (
        <div
          style={{
            backgroundColor: "#FFFBEB",
            borderBottom: "1px solid #FDE68A",
            color: "#92400E",
            padding: "0.7rem 1.25rem",
            textAlign: "center",
            fontSize: "0.86rem",
            fontWeight: 700,
          }}
        >
          Mode Pratinjau: variabel <code>DATABASE_URL</code> Supabase belum diisi. Jalankan{" "}
          <code>supabase_schema_seed.sql</code> di Supabase lalu tambahkan <code>DATABASE_URL</code>{" "}
          di Vercel / <code>.env.local</code> agar seluruh fitur aktif penuh.
        </div>
      )}

      {/* 1. REFINED STICKY EDITORIAL NAVBAR */}
      <header className={`site-header ${scrolled ? "is-scrolled" : ""}`}>
        <nav className="container-xl nav-inner" aria-label="Navigasi utama">
          <a href="#beranda" className="brand-lockup" aria-label="Beranda Peminjaman Alat SMK Telekomunikasi DU">
            <img
              src="/images/logo-sarpras.svg"
              alt="Logo SMK Telekomunikasi DU"
              width={40}
              height={40}
              className="brand-logo"
            />
            <span>
              <span className="brand-title">Peminjaman Alat</span>
              <span className="brand-subtitle">SMK Telekomunikasi DU</span>
            </span>
          </a>

          <ul className="nav-menu">
            {[
              { id: "beranda", label: "Beranda" },
              { id: "keunggulan", label: "Keunggulan Sistem" },
              { id: "cara-pinjam", label: "Alur Peminjaman" },
              { id: "hak-akses", label: "Peran Pengguna" },
              { id: "katalog", label: "Katalog Alat" },
            ].map((item) => (
              <li key={item.id}>
                <a
                  href={`#${item.id}`}
                  className={`nav-link-editorial ${activeNav === item.id ? "is-active" : ""}`}
                >
                  {item.label}
                </a>
              </li>
            ))}
          </ul>

          <div className="nav-right">
            <button
              type="button"
              className="btn-icon-search"
              aria-label="Cari alat di katalog"
              title="Cari alat di katalog"
              onClick={focusCatalogSearch}
            >
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="11" cy="11" r="7" stroke="currentColor" strokeWidth="2.2" />
                <path d="M16.5 16.5L20.5 20.5" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" />
              </svg>
            </button>

            <Link href={dashboardHref} className="btn-editorial-primary">
              <span>{user ? "Dashboard Utama" : "Masuk ke Sistem"}</span>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M5 12H19M13 6L19 12L13 18" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round" />
              </svg>
            </Link>

            <button
              type="button"
              className="btn-mobile-toggle"
              aria-expanded={mobileOpen}
              onClick={() => setMobileOpen((v) => !v)}
            >
              <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 7H20M4 12H20M4 17H15" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" />
              </svg>
              <span>Menu</span>
            </button>
          </div>
        </nav>

        {mobileOpen && (
          <div className="mobile-drawer">
            <ul className="mobile-drawer-list">
              {[
                { id: "beranda", label: "Beranda Utama" },
                { id: "keunggulan", label: "Keunggulan & Simulasi Sistem" },
                { id: "cara-pinjam", label: "Alur Peminjaman Alat" },
                { id: "hak-akses", label: "Pembagian Peran Pengguna" },
                { id: "katalog", label: "Katalog Inventaris Alat" },
              ].map((item) => (
                <li key={item.id}>
                  <a href={`#${item.id}`} onClick={() => setMobileOpen(false)}>
                    {item.label}
                  </a>
                </li>
              ))}
            </ul>
          </div>
        )}
      </header>

      <main id="main-content">
        {/* 2. EDITORIAL HERO + FRAMELESS 3D SCENE + ORGANIC WAVE TRANSITION 1 */}
        <section className="hero-section" id="beranda">
          <svg className="hero-top-ribbon" viewBox="0 0 680 280" fill="none" aria-hidden="true">
            <path d="M0 0H680C540 58 430 120 265 148C135 170 52 214 0 278V0Z" fill="#DBEAFE" fillOpacity="0.55" />
            <path d="M0 0H490C378 44 298 92 178 112C88 128 34 166 0 212V0Z" fill="#BFDBFE" fillOpacity="0.38" />
          </svg>

          <div className="container-xl">
            <div className="hero-grid">
              <div>
                <div className="identity-badge">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M12 3L20 7.5V16.5L12 21L4 16.5V7.5L12 3Z" stroke="currentColor" strokeWidth="2" strokeLinejoin="round" />
                    <path d="M4 7.5L12 12L20 7.5M12 12V21" stroke="currentColor" strokeWidth="2" />
                  </svg>
                  <span>Portal Resmi Unit Sarana &amp; Prasarana Sekolah</span>
                </div>

                <h1 className="hero-headline">Kelola Peminjaman Alat dengan Lebih Terstruktur.</h1>

                <p className="hero-lead">
                  Sistem Informasi Peminjaman Inventaris SMK Telekomunikasi DU untuk memantau ketersediaan barang, mengajukan peminjaman kelas maupun laboratorium, dan mencatat pengembalian secara transparan.
                </p>

                <div className="hero-cta-row">
                  <Link
                    href={user ? dashboardHref : "/login?role=peminjam"}
                    className="btn-editorial-primary"
                  >
                    <span>{user ? "Buka Ruang Kerja Anda" : "Mulai Peminjaman"}</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M5 12H19M13 6L19 12L13 18" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round" />
                    </svg>
                  </Link>

                  <a href="#cara-pinjam" className="btn-editorial-secondary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <circle cx="12" cy="12" r="9" stroke="#2563EB" strokeWidth="2" />
                      <path d="M10.5 8.8L15.5 12L10.5 15.2V8.8Z" fill="#2563EB" />
                    </svg>
                    <span>Pelajari Cara Kerja</span>
                  </a>
                </div>
              </div>

              <div className="hero-visual-stage">
                <svg className="hero-organic-aura" viewBox="0 0 600 460" fill="none" aria-hidden="true">
                  <path d="M74 228C52 126 144 42 276 34C408 26 544 82 566 196C588 310 494 416 346 428C198 440 96 330 74 228Z" fill="#DBEAFE" fillOpacity="0.58" />
                  <path d="M128 274C108 188 188 106 312 96C436 86 542 152 552 246C562 340 468 418 332 422C196 426 148 360 128 274Z" fill="#BFDBFE" fillOpacity="0.34" />
                </svg>

                <div className="hero-scene-wrap">
                  <img
                    src="/images/hero-inventaris-3d.jpg"
                    alt="Komposisi 3D mikroskop laboratorium, buku pelajaran, laptop, proyektor kelas, dan perlengkapan sekolah SMK Telekomunikasi DU"
                    width={720}
                    height={540}
                    fetchPriority="high"
                    className="hero-scene-img"
                  />

                  <div className="hero-status-callout">
                    <span className="callout-check-circle" aria-hidden="true">
                      <svg width="17" height="17" viewBox="0 0 24 24" fill="none">
                        <path d="M12 3.5L19 6.8V12.2C19 16.4 16 19.6 12 20.8C8 19.6 5 16.4 5 12.2V6.8L12 3.5Z" fill="#D1FAE5" stroke="currentColor" strokeWidth="1.9" strokeLinejoin="round" />
                        <path d="M9 12.2L11.1 14.3L15.2 9.9" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round" />
                      </svg>
                    </span>
                    <span>
                      <span className="callout-title">Sirkulasi Terverifikasi</span>
                      <span className="callout-sub">{stats.totalTersedia} Jenis Alat Siap Dipinjam</span>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          {/* ORGANIC WAVE TRANSITION 1 */}
          <div className="wave-transition is-tall" aria-hidden="true">
            <svg viewBox="0 0 1440 148" preserveAspectRatio="none">
              <path fill="#BFDBFE" fillOpacity="0.46" d="M0,34 C230,118 540,126 875,62 C1130,14 1310,12 1440,48 L1440,148 L0,148 Z" />
              <path fill="#DBEAFE" fillOpacity="0.78" d="M0,72 C310,16 695,134 1065,60 C1245,24 1365,38 1440,74 L1440,148 L0,148 Z" />
              <path fill="#F6FAFF" d="M0,98 C355,142 825,40 1215,92 C1330,107 1398,112 1440,102 L1440,148 L0,148 Z" />
            </svg>
          </div>
        </section>

        {/* 3. UNIFIED HORIZONTAL STATISTICS PANEL + ORGANIC WAVE TRANSITION 2 */}
        <section className="stats-bridge-section" aria-label="Ringkasan Statistik Inventaris">
          <div className="container-xl stats-panel-wrap">
            <div className="stats-horizontal-panel">
              <div className="stat-cell">
                <span className="stat-circle-icon is-blue" aria-hidden="true">
                  <svg width="23" height="23" viewBox="0 0 24 24" fill="none">
                    <path d="M12 3L20 7.5V16.5L12 21L4 16.5V7.5L12 3Z" fill="#DBEAFE" stroke="currentColor" strokeWidth="2" strokeLinejoin="round" />
                    <path d="M4 7.5L12 12L20 7.5M12 12V21" stroke="currentColor" strokeWidth="2" />
                  </svg>
                </span>
                <div>
                  <span className="stat-figure">{stats.totalAlat}</span>
                  <span className="stat-label">Jenis Alat</span>
                </div>
              </div>

              <div className="stat-cell">
                <span className="stat-circle-icon is-indigo" aria-hidden="true">
                  <svg width="23" height="23" viewBox="0 0 24 24" fill="none">
                    <rect x="4" y="5" width="16" height="14" rx="2.5" fill="#E0E7FF" stroke="currentColor" strokeWidth="2" />
                    <path d="M8 10H16M8 14H13" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
                  </svg>
                </span>
                <div>
                  <span className="stat-figure">{stats.unitAktif}</span>
                  <span className="stat-label">Unit Tersedia</span>
                </div>
              </div>

              <div className="stat-cell">
                <span className="stat-circle-icon is-emerald" aria-hidden="true">
                  <svg width="23" height="23" viewBox="0 0 24 24" fill="none">
                    <path d="M12 20.5C16.2 16.2 18.5 12.9 18.5 9.5C18.5 5.9 15.6 3.2 12 3.2C8.4 3.2 5.5 5.9 5.5 9.5C5.5 12.9 7.8 16.2 12 20.5Z" fill="#D1FAE5" stroke="currentColor" strokeWidth="2" strokeLinejoin="round" />
                    <circle cx="12" cy="9.5" r="2.2" stroke="currentColor" strokeWidth="2" />
                  </svg>
                </span>
                <div>
                  <span className="stat-figure">{stats.totalKategori}</span>
                  <span className="stat-label">Kategori Ruang</span>
                </div>
              </div>

              <div className="stat-cell">
                <span className="stat-circle-icon is-amber" aria-hidden="true">
                  <svg width="23" height="23" viewBox="0 0 24 24" fill="none">
                    <rect x="4" y="5" width="16" height="15" rx="2.5" fill="#FEF3C7" stroke="currentColor" strokeWidth="2" />
                    <path d="M8 3.5V6.5M16 3.5V6.5M4 9.5H20" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
                    <path d="M9.2 14.3L11.1 16.2L15 12.3" stroke="currentColor" strokeWidth="2.1" strokeLinecap="round" strokeLinejoin="round" />
                  </svg>
                </span>
                <div>
                  <span className="stat-figure">{stats.totalSelesai}</span>
                  <span className="stat-label">Peminjaman Tuntas</span>
                </div>
              </div>
            </div>
          </div>

          <div className="wave-transition" aria-hidden="true">
            <svg viewBox="0 0 1440 96" preserveAspectRatio="none">
              <path fill="#DBEAFE" fillOpacity="0.42" d="M0,48 C360,92 920,4 1440,52 L1440,96 L0,96 Z" />
              <path fill="#FFFFFF" d="M0,64 C420,16 980,88 1440,36 L1440,96 L0,96 Z" />
            </svg>
          </div>
        </section>

        {/* 4. EDITORIAL KEUNGGULAN SISTEM + LIVE WORKBENCH */}
        <section className="section-features" id="keunggulan">
          <svg className="features-bg-wave" viewBox="0 0 760 360" fill="none" aria-hidden="true">
            <path d="M760 44C620 62 518 148 372 198C226 248 94 246 0 360H760V44Z" fill="#EFF6FF" />
            <path d="M760 124C642 138 548 206 418 248C288 290 168 296 74 360H760V124Z" fill="#DBEAFE" fillOpacity="0.45" />
          </svg>

          <div className="container-xl">
            <div className="editorial-split-grid">
              <div>
                <span className="editorial-overline">Mengapa Memilih Sistem Ini?</span>
                <h2 className="section-title">Solusi Modern untuk Manajemen Inventaris Sekolah</h2>
                <p className="section-subtitle">
                  Menggantikan buku catatan manual dengan sistem sirkulasi terpusat. Siswa, bapak/ibu guru, serta petugas ruang sarpras dapat memantau ketersediaan barang dan jadwal pengembalian dengan cepat dan terorganisir.
                </p>

                <div className="editorial-intro-actions">
                  <a href="#cara-pinjam" className="btn-editorial-primary">
                    Pelajari Alur Sistem
                  </a>
                  <a href="#simulasi-interaktif" className="btn-editorial-secondary">
                    Uji Simulasi Stok
                  </a>
                </div>
              </div>

              <div className="editorial-cards-grid">
                <article className="editorial-feature-card is-primary-card">
                  <div className="feature-head-row">
                    <span className="feature-icon-circle" style={{ backgroundColor: "#EFF6FF", color: "#2563EB", border: "1px solid #DBEAFE" }} aria-hidden="true">
                      <svg width="21" height="21" viewBox="0 0 24 24" fill="none">
                        <path d="M12 4V12L17 15" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round" />
                        <circle cx="12" cy="12" r="8.5" stroke="currentColor" strokeWidth="2" />
                      </svg>
                    </span>
                    <span className="feature-meta-tag">Pengajuan Daring</span>
                  </div>
                  <h3 className="feature-card-title">Proses Cepat</h3>
                  <p className="feature-card-desc">
                    Ajukan peminjaman proyektor kelas, mikroskop laboratorium, atau alat olahraga langsung dari portal tanpa mengantre buku tulis manual.
                  </p>
                </article>

                <article className="editorial-feature-card is-staggered">
                  <div className="feature-head-row">
                    <span className="feature-icon-circle" style={{ backgroundColor: "#ECFDF5", color: "#059669", border: "1px solid #A7F3D0" }} aria-hidden="true">
                      <svg width="21" height="21" viewBox="0 0 24 24" fill="none">
                        <path d="M12 3.2L19.5 6.8V12.4C19.5 16.9 16.3 20.3 12 21.6C7.7 20.3 4.5 16.9 4.5 12.4V6.8L12 3.2Z" stroke="currentColor" strokeWidth="2" strokeLinejoin="round" />
                        <path d="M8.8 12.2L11 14.4L15.4 9.8" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round" />
                      </svg>
                    </span>
                    <span className="feature-meta-tag">Basis Data Tunggal</span>
                  </div>
                  <h3 className="feature-card-title">Data Terpusat</h3>
                  <p className="feature-card-desc">
                    Seluruh kapasitas unit, kondisi fisik barang, pemicu pemotongan stok otomatis, dan riwayat aktivitas tersimpan rapi dalam satu sistem.
                  </p>
                </article>

                <article className="editorial-feature-card">
                  <div className="feature-head-row">
                    <span className="feature-icon-circle" style={{ backgroundColor: "#EEF2FF", color: "#3730A3", border: "1px solid #C7D2FE" }} aria-hidden="true">
                      <svg width="21" height="21" viewBox="0 0 24 24" fill="none">
                        <rect x="4" y="4" width="16" height="16" rx="3" stroke="currentColor" strokeWidth="2" />
                        <path d="M8.5 15.5V11.5M12 15.5V8.5M15.5 15.5V13" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" />
                      </svg>
                    </span>
                    <span className="feature-meta-tag">Pantauan Langsung</span>
                  </div>
                  <h3 className="feature-card-title">Transparan</h3>
                  <p className="feature-card-desc">
                    Ketahui sisa unit aktif di setiap ruang penyimpanan, tenggat tanggal pengembalian, serta rincian denda keterlambatan sejak awal.
                  </p>
                </article>

                <article className="editorial-feature-card is-staggered">
                  <div className="feature-head-row">
                    <span className="feature-icon-circle" style={{ backgroundColor: "#FFFBEB", color: "#B45309", border: "1px solid #FDE68A" }} aria-hidden="true">
                      <svg width="21" height="21" viewBox="0 0 24 24" fill="none">
                        <rect x="3.5" y="4.5" width="17" height="12.5" rx="2.2" stroke="currentColor" strokeWidth="2" />
                        <path d="M8.5 20H15.5M12 17V20" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
                      </svg>
                    </span>
                    <span className="feature-meta-tag">Lintas Perangkat</span>
                  </div>
                  <h3 className="feature-card-title">Antarmuka Modern</h3>
                  <p className="feature-card-desc">
                    Tata letak bersih, kontras teks teruji, dan navigasi responsif yang nyaman diakses dari komputer laboratorium, laptop guru, maupun ponsel.
                  </p>
                </article>
              </div>
            </div>

            {/* Interactive Simulator Workbench */}
            <div className="simulator-shell" id="simulasi-interaktif">
              <div>
                <span className="editorial-overline">Pratinjau Interaktif</span>
                <h3 style={{ fontSize: "1.45rem", marginBottom: "0.65rem" }}>
                  Simulasi Saldo Stok &amp; Perhitungan Denda Otomatis
                </h3>
                <p style={{ color: "var(--text-body)", fontSize: "0.95rem", marginBottom: "1.2rem" }}>
                  Basis data dilengkapi pemicu otomatis (<code>Trigger PostgreSQL</code>) untuk memotong serta memulihkan saldo stok unit, ditambah fungsi perhitungan denda harian (<code>fn_hitung_denda</code>) yang presisi.
                </p>
                <div style={{ display: "flex", flexWrap: "wrap", gap: "0.65rem" }}>
                  <a href="#katalog" className="btn-editorial-secondary" style={{ minHeight: 44, fontSize: "0.86rem" }}>
                    Lihat Katalog Lengkap
                  </a>
                  {!user && (
                    <Link href="/login" className="btn-editorial-primary" style={{ minHeight: 44, fontSize: "0.86rem" }}>
                      Coba Akun Evaluasi UKK
                    </Link>
                  )}
                </div>
              </div>

              <div className="workbench-card">
                <div className="workbench-tabs" role="tablist" aria-label="Simulasi Sistem">
                  <button
                    type="button"
                    className="workbench-tab-btn"
                    role="tab"
                    aria-selected={wbTab === "stok"}
                    onClick={() => setWbTab("stok")}
                  >
                    Simulasi Saldo Stok
                  </button>
                  <button
                    type="button"
                    className="workbench-tab-btn"
                    role="tab"
                    aria-selected={wbTab === "denda"}
                    onClick={() => setWbTab("denda")}
                  >
                    Kalkulator Denda Harian
                  </button>
                </div>

                {wbTab === "stok" ? (
                  <div>
                    {alatList.slice(0, 3).map((item, idx) => {
                      const borrowed = Boolean(borrowedSim[idx]);
                      const avail = borrowed ? Math.max(item.stok_tersedia - 1, 0) : item.stok_tersedia;
                      const ratio = item.stok_total > 0 ? Math.min(avail / item.stok_total, 1) : 0;
                      return (
                        <div className="sim-row-item" key={item.id_alat}>
                          <img src={item.image_url} alt={item.nama_alat} width={44} height={44} loading="lazy" className="sim-thumb" />
                          <div style={{ minWidth: 0 }}>
                            <div style={{ fontSize: "0.86rem", fontWeight: 800, whiteSpace: "nowrap", overflow: "hidden", textOverflow: "ellipsis" }}>
                              {item.nama_alat}
                            </div>
                            <div style={{ display: "flex", alignItems: "center", gap: "0.65rem" }}>
                              <div className="sim-bar-track" aria-hidden="true">
                                <div className="sim-bar-fill" style={{ transform: `scaleX(${ratio.toFixed(3)})` }} />
                              </div>
                              <span className="font-mono" style={{ fontSize: "0.75rem", fontWeight: 700, color: "var(--text-muted)", whiteSpace: "nowrap" }}>
                                {avail}/{item.stok_total}
                              </span>
                            </div>
                          </div>
                          {item.stok_tersedia > 0 ? (
                            <button
                              type="button"
                              className={`btn-sim-action ${borrowed ? "is-borrowed" : ""}`}
                              onClick={() => setBorrowedSim((prev) => ({ ...prev, [idx]: !prev[idx] }))}
                            >
                              {borrowed ? "Kembalikan" : "Uji Pinjam"}
                            </button>
                          ) : (
                            <span className="status-chip err">Habis</span>
                          )}
                        </div>
                      );
                    })}
                    <p style={{ fontSize: "0.8rem", color: "var(--text-muted)", marginTop: "0.5rem" }}>
                      Klik tombol <strong>Uji Pinjam</strong> untuk mencoba simulasi pengurangan dan pemulihan stok unit.
                    </p>
                  </div>
                ) : (
                  <div>
                    <label htmlFor="calcSelectAlat" style={{ display: "block", fontSize: "0.82rem", fontWeight: 700, marginBottom: "0.35rem" }}>
                      Pilih Barang Inventaris
                    </label>
                    <select
                      id="calcSelectAlat"
                      className="select-modern"
                      value={calcRate}
                      onChange={(e) => setCalcRate(Number(e.target.value))}
                    >
                      {alatList.map((a) => (
                        <option key={a.id_alat} value={a.denda_per_hari}>
                          {a.nama_alat} ({formatRupiah(a.denda_per_hari)}/hari)
                        </option>
                      ))}
                    </select>

                    <div className="calc-grid-2">
                      <div>
                        <span style={{ display: "block", fontSize: "0.78rem", fontWeight: 700, color: "var(--text-muted)", marginBottom: "0.3rem" }}>
                          Jumlah Unit
                        </span>
                        <div className="stepper-control">
                          <button type="button" className="stepper-btn" aria-label="Kurangi unit" onClick={() => setCalcQty((v) => Math.max(1, v - 1))}>
                            -
                          </button>
                          <span className="font-mono" style={{ fontSize: "0.86rem", fontWeight: 700 }}>
                            {calcQty} Unit
                          </span>
                          <button type="button" className="stepper-btn" aria-label="Tambah unit" onClick={() => setCalcQty((v) => Math.min(10, v + 1))}>
                            +
                          </button>
                        </div>
                      </div>
                      <div>
                        <span style={{ display: "block", fontSize: "0.78rem", fontWeight: 700, color: "var(--text-muted)", marginBottom: "0.3rem" }}>
                          Hari Terlambat
                        </span>
                        <div className="stepper-control">
                          <button type="button" className="stepper-btn" aria-label="Kurangi hari terlambat" onClick={() => setCalcDays((v) => Math.max(0, v - 1))}>
                            -
                          </button>
                          <span className="font-mono" style={{ fontSize: "0.86rem", fontWeight: 700 }}>
                            {calcDays} Hari
                          </span>
                          <button type="button" className="stepper-btn" aria-label="Tambah hari terlambat" onClick={() => setCalcDays((v) => Math.min(14, v + 1))}>
                            +
                          </button>
                        </div>
                      </div>
                    </div>

                    <div className="calc-summary-strip">
                      <div>
                        <div style={{ fontSize: "0.78rem", fontWeight: 700, color: "var(--text-muted)" }}>
                          Estimasi Denda (<code>fn_hitung_denda</code>)
                        </div>
                        <span className={`status-chip ${calcDays === 0 ? "ok" : "warn"}`} style={{ marginTop: "0.2rem" }}>
                          {calcDays === 0 ? "Tepat Waktu (Bebas Denda)" : `Terlambat ${calcDays} Hari`}
                        </span>
                      </div>
                      <span className="font-mono" style={{ fontSize: "1.32rem", fontWeight: 800, color: "var(--primary-deep)" }}>
                        {formatRupiah(calcTotal)}
                      </span>
                    </div>
                  </div>
                )}
              </div>
            </div>
          </div>
        </section>

        {/* ORGANIC WAVE TRANSITION 3A */}
        <div className="wave-transition" style={{ backgroundColor: "#FFFFFF" }} aria-hidden="true">
          <svg viewBox="0 0 1440 116" preserveAspectRatio="none">
            <path fill="#BFDBFE" fillOpacity="0.38" d="M0,62 C260,12 620,108 1020,44 C1215,14 1355,28 1440,56 L1440,116 L0,116 Z" />
            <path fill="#DBEAFE" fillOpacity="0.65" d="M0,34 C340,106 790,18 1190,68 C1310,83 1390,78 1440,66 L1440,116 L0,116 Z" />
            <path fill="#EEF5FF" d="M0,80 C390,30 850,112 1260,64 C1345,54 1405,60 1440,70 L1440,116 L0,116 Z" />
          </svg>
        </div>

        {/* 5. ALUR PEMINJAMAN (4 TAHAP) */}
        <section className="section-workflow" id="cara-pinjam">
          <div className="container-xl">
            <div className="workflow-header-row">
              <div style={{ maxWidth: 620 }}>
                <span className="editorial-overline">Alur Sirkulasi</span>
                <h2 className="section-title">Empat Tahap Peminjaman Alat di Sekolah</h2>
                <p className="section-subtitle">
                  Prosedur terstandar mulai dari pengecekan unit di katalog hingga pemeriksaan fisik barang saat kembali ke ruang sarpras.
                </p>
              </div>
              <a href="#katalog" className="btn-editorial-secondary">
                Telusuri Katalog Alat
              </a>
            </div>

            <div className="workflow-progress-track" aria-hidden="true">
              <div className="workflow-progress-fill" style={{ transform: `scaleX(${activeStep * 0.25})` }} />
            </div>

            <ol className="workflow-grid">
              {[
                { num: 1, title: "Pilih Alat di Katalog", desc: "Cari peralatan berdasarkan kategori atau ruangan, lalu pastikan unit tersedia dan kondisinya baik." },
                { num: 2, title: "Ajukan Jadwal Pinjam", desc: "Isi jumlah unit, tanggal pinjam, rencana tanggal pengembalian, serta keterangan kegiatan belajar." },
                { num: 3, title: "Verifikasi Petugas", desc: "Petugas ruang sarpras memverifikasi pengajuan. Saat disetujui, stok otomatis terpotong dan alat diambil." },
                { num: 4, title: "Pengembalian Tuntas", desc: "Kembalikan alat tepat jadwal ke petugas sarpras untuk pemeriksaan kondisi fisik dan pemulihan stok." },
              ].map((step) => (
                <li
                  key={step.num}
                  className={`workflow-step-card ${activeStep === step.num ? "is-current" : ""}`}
                  tabIndex={0}
                  onClick={() => setActiveStep(step.num)}
                  onKeyDown={(e) => {
                    if (e.key === "Enter" || e.key === " ") {
                      e.preventDefault();
                      setActiveStep(step.num);
                    }
                  }}
                >
                  <div className="step-badge-row">
                    <span className="step-number-tag">Tahap 0{step.num}</span>
                  </div>
                  <h3 className="feature-card-title">{step.title}</h3>
                  <p className="feature-card-desc">{step.desc}</p>
                </li>
              ))}
            </ol>

            <div className="workflow-live-banner" role="status" aria-live="polite">
              <span style={{ fontSize: "0.91rem", fontWeight: 700, color: "var(--navy)" }}>
                {STEP_DESCRIPTIONS[activeStep]}
              </span>
              <span style={{ fontSize: "0.81rem", fontWeight: 600, color: "var(--text-muted)" }}>
                Klik kartu tahap di atas untuk membaca detail prosedur
              </span>
            </div>
          </div>
        </section>

        {/* ORGANIC WAVE TRANSITION 3B */}
        <div className="wave-transition" style={{ backgroundColor: "#EEF5FF" }} aria-hidden="true">
          <svg viewBox="0 0 1440 96" preserveAspectRatio="none">
            <path fill="#DBEAFE" fillOpacity="0.6" d="M0,26 C380,92 860,6 1440,58 L1440,96 L0,96 Z" />
            <path fill="#FFFFFF" d="M0,58 C420,104 980,18 1440,68 L1440,96 L0,96 Z" />
          </svg>
        </div>

        {/* 6. PEMBAGIAN AKSES PENGGUNA */}
        <section className="section-roles" id="hak-akses">
          <div className="container-xl">
            <div className="roles-editorial-banner">
              <div>
                <span className="editorial-overline">Peran &amp; Hak Akses</span>
                <h2 className="section-title">Pembagian Akses Sesuai Tugas di Sekolah</h2>
                <p className="section-subtitle" style={{ color: "var(--text-body)", maxWidth: "52ch" }}>
                  Setiap akun langsung diarahkan secara otomatis ke ruang kerja masing-masing begitu berhasil masuk ke dalam sistem.
                </p>
              </div>
              <div className="roles-banner-art">
                <img
                  src="/images/roles-sekolah-3d.jpg"
                  alt="Ilustrasi 3D tiga peran pengguna: Siswa dan Guru Peminjam, Petugas Sarpras, serta Administrator Sistem"
                  width={560}
                  height={315}
                  loading="lazy"
                />
              </div>
            </div>

            <div className="roles-cards-grid">
              <article className="role-portal-card">
                <div>
                  <div className="role-card-header">
                    <span className="role-icon-badge" style={{ backgroundColor: "#EFF6FF", color: "#2563EB", border: "1px solid #DBEAFE" }} aria-hidden="true">
                      <svg width="25" height="25" viewBox="0 0 24 24" fill="none">
                        <path d="M3 9L12 4L21 9L12 14L3 9Z" fill="#DBEAFE" stroke="currentColor" strokeWidth="2" strokeLinejoin="round" />
                        <path d="M6.5 11.2V16.2C6.5 18.1 9 19.8 12 19.8C15 19.8 17.5 18.1 17.5 16.2V11.2" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
                      </svg>
                    </span>
                    <div>
                      <span className="role-eyebrow" style={{ color: "#1D4ED8" }}>Warga Sekolah</span>
                      <h3 className="role-name">Peminjam (Siswa &amp; Guru)</h3>
                    </div>
                  </div>
                  <p className="role-desc">
                    Digunakan oleh siswa dan bapak/ibu guru SMK Telekomunikasi DU saat meminjam peralatan KBM, praktikum kejuruan, laboratorium, maupun kegiatan ekstrakurikuler.
                  </p>
                  <ul className="role-perm-list">
                    <li><span className="perm-check" style={{ backgroundColor: "#EFF6FF", color: "#2563EB" }}>✓</span><span>Mencari ketersediaan alat per kategori dan ruangan</span></li>
                    <li><span className="perm-check" style={{ backgroundColor: "#EFF6FF", color: "#2563EB" }}>✓</span><span>Mengajukan jadwal peminjaman secara daring</span></li>
                    <li><span className="perm-check" style={{ backgroundColor: "#EFF6FF", color: "#2563EB" }}>✓</span><span>Memantau tenggat kembali dan riwayat pinjaman</span></li>
                  </ul>
                </div>
                <Link href="/login?role=peminjam" className="btn-role-blue">
                  <span>Masuk sebagai Peminjam</span>
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M5 12H19M13 6L19 12L13 18" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round" />
                  </svg>
                </Link>
              </article>

              <article className="role-portal-card">
                <div>
                  <div className="role-card-header">
                    <span className="role-icon-badge" style={{ backgroundColor: "#ECFDF5", color: "#059669", border: "1px solid #A7F3D0" }} aria-hidden="true">
                      <svg width="25" height="25" viewBox="0 0 24 24" fill="none">
                        <rect x="5" y="3.5" width="14" height="17" rx="2.5" fill="#D1FAE5" stroke="currentColor" strokeWidth="2" />
                        <path d="M9 12.2L11.2 14.4L15.4 9.8" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round" />
                      </svg>
                    </span>
                    <div>
                      <span className="role-eyebrow" style={{ color: "#065F46" }}>Operasional Ruang Sarpras</span>
                      <h3 className="role-name">Petugas Sarpras</h3>
                    </div>
                  </div>
                  <p className="role-desc">
                    Menyetujui atau menolak permohonan peminjaman masuk, memeriksa fisik barang saat kembali, serta mencetak dokumen laporan penggunaan berkala.
                  </p>
                  <ul className="role-perm-list">
                    <li><span className="perm-check" style={{ backgroundColor: "#ECFDF5", color: "#059669" }}>✓</span><span>Verifikasi dan persetujuan permohonan pinjam</span></li>
                    <li><span className="perm-check" style={{ backgroundColor: "#ECFDF5", color: "#059669" }}>✓</span><span>Proses pengembalian fisik dan hitung denda otomatis</span></li>
                    <li><span className="perm-check" style={{ backgroundColor: "#ECFDF5", color: "#059669" }}>✓</span><span>Cetak laporan resmi ber-kop SMK Telekomunikasi DU</span></li>
                  </ul>
                </div>
                <Link href="/login?role=petugas" className="btn-role-emerald">
                  <span>Masuk sebagai Petugas</span>
                </Link>
              </article>

              <article className="role-portal-card">
                <div>
                  <div className="role-card-header">
                    <span className="role-icon-badge" style={{ backgroundColor: "#FFFBEB", color: "#B45309", border: "1px solid #FDE68A" }} aria-hidden="true">
                      <svg width="25" height="25" viewBox="0 0 24 24" fill="none">
                        <path d="M12 3.5L19.5 7V12.5C19.5 16.9 16.3 20.3 12 21.5C7.7 20.3 4.5 16.9 4.5 12.5V7L12 3.5Z" fill="#FEF3C7" stroke="currentColor" strokeWidth="2" strokeLinejoin="round" />
                        <circle cx="12" cy="12" r="2.5" stroke="currentColor" strokeWidth="2" />
                      </svg>
                    </span>
                    <div>
                      <span className="role-eyebrow" style={{ color: "#92400E" }}>Pengelola Master Sistem</span>
                      <h3 className="role-name">Administrator</h3>
                    </div>
                  </div>
                  <p className="role-desc">
                    Mengelola keseluruhan data master peralatan sekolah, kapasitas stok unit, kategori ruang penyimpanan, serta hak akses akun seluruh pengguna.
                  </p>
                  <ul className="role-perm-list">
                    <li><span className="perm-check" style={{ backgroundColor: "#FFFBEB", color: "#B45309" }}>✓</span><span>Kelola data master alat, stok, dan tarif denda</span></li>
                    <li><span className="perm-check" style={{ backgroundColor: "#FFFBEB", color: "#B45309" }}>✓</span><span>Atur kategori ruang dan manajemen akun pengguna</span></li>
                    <li><span className="perm-check" style={{ backgroundColor: "#FFFBEB", color: "#B45309" }}>✓</span><span>Pantau seluruh transaksi dan log audit sistem</span></li>
                  </ul>
                </div>
                <Link href="/login?role=admin" className="btn-role-amber">
                  <span>Masuk sebagai Admin</span>
                </Link>
              </article>
            </div>
          </div>
        </section>

        {/* 7. KATALOG INVENTARIS ALAT */}
        <section className="section-catalog" id="katalog">
          <div className="container-xl">
            <div className="catalog-hero-banner">
              <div>
                <span className="editorial-overline">Katalog Inventaris</span>
                <h2 className="section-title">Daftar Inventaris Alat Sekolah</h2>
                <p className="section-subtitle" style={{ color: "var(--text-body)", maxWidth: "52ch" }}>
                  Temukan informasi lengkap mengenai peralatan belajar, laboratorium, olahraga, dan kesenian beserta lokasi ruang penyimpanan, stok tersedia, kondisi barang, dan tarif denda harian.
                </p>
              </div>
              <div className="catalog-banner-art">
                <img
                  src="/images/katalog-banner-3d.jpg"
                  alt="Ilustrasi 3D peralatan inventaris sekolah meliputi laptop, proyektor, headphone, mikroskop, dan bola basket"
                  width={560}
                  height={315}
                  loading="lazy"
                />
              </div>
            </div>

            <div className="catalog-filter-bar" role="search" aria-label="Pencarian dan penyaringan katalog alat">
              <div className="search-box-modern">
                <svg className="search-box-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <circle cx="11" cy="11" r="7" stroke="currentColor" strokeWidth="2.2" />
                  <path d="M16.5 16.5L20.5 20.5" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" />
                </svg>
                <label htmlFor="catalogSearchInput" className="skip-link">
                  Cari nama alat, kode, kategori, atau ruangan
                </label>
                <input
                  ref={searchInputRef}
                  type="search"
                  id="catalogSearchInput"
                  className="search-input-modern"
                  placeholder="Cari nama alat, kode inventaris, atau ruang..."
                  value={searchTerm}
                  onChange={(e) => setSearchTerm(e.target.value)}
                />
              </div>

              <div>
                <label htmlFor="filterRuanganSelect" className="skip-link">
                  Filter Ruangan Penyimpanan
                </label>
                <select
                  id="filterRuanganSelect"
                  className="select-modern"
                  value={selectedRoom}
                  onChange={(e) => setSelectedRoom(e.target.value)}
                >
                  <option value="all">Semua Ruangan</option>
                  {DAFTAR_RUANGAN.map((r) => (
                    <option key={r} value={r.toLowerCase()}>
                      {r}
                    </option>
                  ))}
                </select>
              </div>

              <div>
                <label htmlFor="filterAvailSelect" className="skip-link">
                  Filter Status Ketersediaan
                </label>
                <select
                  id="filterAvailSelect"
                  className="select-modern"
                  value={selectedAvail}
                  onChange={(e) => setSelectedAvail(e.target.value)}
                >
                  <option value="all">Semua Ketersediaan</option>
                  <option value="ready">Tersedia (Siap Pinjam)</option>
                  <option value="empty">Stok Sedang Dipinjam</option>
                </select>
              </div>

              <div className="view-mode-switch" role="group" aria-label="Tampilan katalog">
                <button
                  type="button"
                  className={`view-mode-btn ${viewMode === "grid" ? "is-active" : ""}`}
                  aria-label="Tampilan kartu grid"
                  onClick={() => setViewMode("grid")}
                >
                  <svg width="17" height="17" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <rect x="2.5" y="2.5" width="6" height="6" rx="1.5" stroke="currentColor" strokeWidth="2" />
                    <rect x="11.5" y="2.5" width="6" height="6" rx="1.5" stroke="currentColor" strokeWidth="2" />
                    <rect x="2.5" y="11.5" width="6" height="6" rx="1.5" stroke="currentColor" strokeWidth="2" />
                    <rect x="11.5" y="11.5" width="6" height="6" rx="1.5" stroke="currentColor" strokeWidth="2" />
                  </svg>
                </button>
                <button
                  type="button"
                  className={`view-mode-btn ${viewMode === "table" ? "is-active" : ""}`}
                  aria-label="Tampilan daftar tabel"
                  onClick={() => setViewMode("table")}
                >
                  <svg width="17" height="17" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M3 5H17M3 10H17M3 15H17" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" />
                  </svg>
                </button>
              </div>
            </div>

            <div className="catalog-workspace">
              <aside className="catalog-sidebar" aria-label="Filter Kategori Alat">
                <h3 className="sidebar-heading">Filter Kategori</h3>
                <div className="cat-filter-list">
                  <button
                    type="button"
                    className={`cat-filter-btn ${selectedCategory === "all" ? "is-active" : ""}`}
                    onClick={() => setSelectedCategory("all")}
                  >
                    <span style={{ display: "inline-flex", alignItems: "center", gap: "0.55rem", minWidth: 0, overflow: "hidden" }}>
                      <span className="cat-radio-dot" aria-hidden="true" />
                      <span style={{ overflow: "hidden", textOverflow: "ellipsis", whiteSpace: "nowrap" }}>Semua Kategori</span>
                    </span>
                    <span className="cat-count-pill">{alatList.length}</span>
                  </button>

                  {kategoriList.map((kat) => {
                    const key = kat.nama_kategori.toLowerCase();
                    return (
                      <button
                        key={kat.id_kategori}
                        type="button"
                        className={`cat-filter-btn ${selectedCategory === key ? "is-active" : ""}`}
                        onClick={() => setSelectedCategory(key)}
                      >
                        <span style={{ display: "inline-flex", alignItems: "center", gap: "0.55rem", minWidth: 0, overflow: "hidden" }}>
                          <span className="cat-radio-dot" aria-hidden="true" />
                          <span style={{ overflow: "hidden", textOverflow: "ellipsis", whiteSpace: "nowrap" }}>{kat.nama_kategori}</span>
                        </span>
                        <span className="cat-count-pill">{kat.alat_count}</span>
                      </button>
                    );
                  })}
                </div>

                <div style={{ marginTop: "1.1rem", paddingTop: "0.95rem", borderTop: "1px solid var(--border-soft)" }}>
                  <button
                    type="button"
                    className="btn-editorial-secondary"
                    style={{ width: "100%", minHeight: 44, fontSize: "0.84rem" }}
                    onClick={resetFilters}
                  >
                    Reset Semua Filter
                  </button>
                </div>
              </aside>

              <div>
                <div className="catalog-meta-strip" aria-live="polite">
                  <span>
                    Menampilkan <strong>{filteredAlat.length}</strong> dari {alatList.length} peralatan sekolah
                  </span>
                  <span>Pengambilan Fisik: Ruang Sarpras SMK Telekomunikasi DU</span>
                </div>

                {filteredAlat.length === 0 ? (
                  <div className="empty-catalog-state" role="status">
                    <h3 style={{ fontSize: "1.12rem", marginBottom: "0.35rem" }}>Tidak Ada Alat yang Sesuai Filter</h3>
                    <p style={{ color: "var(--text-muted)", fontSize: "0.92rem", maxWidth: "44ch", margin: "0 auto 1.15rem" }}>
                      Coba gunakan kata kunci pencarian lain atau atur ulang filter kategori, ruangan, dan ketersediaan.
                    </p>
                    <button type="button" className="btn-editorial-primary" onClick={resetFilters}>
                      Tampilkan Semua Peralatan
                    </button>
                  </div>
                ) : viewMode === "grid" ? (
                  <div className="product-grid">
                    {filteredAlat.map((alat) => {
                      const isReady = alat.stok_tersedia > 0;
                      const actionHref =
                        user?.role === "peminjam"
                          ? `/peminjam/pinjam/tambah?id_alat=${alat.id_alat}`
                          : user
                          ? `/${user.role}/dashboard`
                          : "/login?role=peminjam";
                      return (
                        <article className="product-card" key={alat.id_alat}>
                          <div className="product-media">
                            <img src={alat.image_url} alt={alat.nama_alat} width={480} height={315} loading="lazy" className="product-img" />
                            <span className={`badge-avail ${isReady ? "is-ready" : "is-empty"}`}>
                              {isReady ? "Tersedia" : "Stok Habis"}
                            </span>
                            <span className="badge-code-chip">{alat.kode_alat}</span>
                          </div>
                          <div className="product-body">
                            <div className="product-room-tag">
                              <span>{alat.ruangan}</span>
                            </div>
                            <h3 className="product-title">{alat.nama_alat}</h3>
                            <div className="product-specs-box">
                              <div className="spec-line">
                                <span className="spec-k">Stok Tersedia</span>
                                <span className="spec-v font-mono">
                                  {alat.stok_tersedia} / {alat.stok_total} Unit
                                </span>
                              </div>
                              <div className="spec-line">
                                <span className="spec-k">Kondisi Barang</span>
                                <span className="spec-v" style={{ color: alat.kondisi === "Baik" ? "#065F46" : "#92400E" }}>
                                  {alat.kondisi}
                                </span>
                              </div>
                              <div className="spec-line">
                                <span className="spec-k">Denda Harian</span>
                                <span className="spec-v font-mono" style={{ color: "#991B1B" }}>
                                  {formatRupiah(alat.denda_per_hari)}/hari
                                </span>
                              </div>
                            </div>
                            <div className="product-footer-row">
                              <span className="cat-pill-soft" title={alat.nama_kategori}>
                                {alat.nama_kategori}
                              </span>
                              {isReady ? (
                                <Link href={actionHref} className="btn-borrow-card">
                                  {user && user.role !== "peminjam" ? "Kelola" : "Pinjam Alat"}
                                </Link>
                              ) : (
                                <span className="status-chip err">Sedang Habis</span>
                              )}
                            </div>
                          </div>
                        </article>
                      );
                    })}
                  </div>
                ) : (
                  <div className="workspace-panel">
                    <div className="table-wrap">
                      <table className="table-clean">
                        <thead>
                          <tr>
                            <th>Alat &amp; Kode</th>
                            <th>Kategori &amp; Ruangan</th>
                            <th>Stok</th>
                            <th>Kondisi</th>
                            <th>Denda Harian</th>
                            <th>Status</th>
                            <th style={{ textAlign: "right" }}>Aksi</th>
                          </tr>
                        </thead>
                        <tbody>
                          {filteredAlat.map((alat) => {
                            const isReady = alat.stok_tersedia > 0;
                            const actionHref =
                              user?.role === "peminjam"
                                ? `/peminjam/pinjam/tambah?id_alat=${alat.id_alat}`
                                : user
                                ? `/${user.role}/dashboard`
                                : "/login?role=peminjam";
                            return (
                              <tr key={alat.id_alat}>
                                <td>
                                  <div style={{ display: "flex", alignItems: "center", gap: "0.75rem" }}>
                                    <img src={alat.image_url} alt={alat.nama_alat} width={52} height={40} loading="lazy" style={{ width: 52, height: 40, borderRadius: 8, objectFit: "cover", border: "1px solid var(--border)" }} />
                                    <div>
                                      <div className="table-primary-text">{alat.nama_alat}</div>
                                      <div className="font-mono" style={{ fontSize: "0.75rem", color: "var(--primary)" }}>{alat.kode_alat}</div>
                                    </div>
                                  </div>
                                </td>
                                <td>
                                  <div style={{ fontWeight: 700 }}>{alat.nama_kategori}</div>
                                  <div style={{ fontSize: "0.8rem", color: "var(--text-muted)" }}>{alat.ruangan}</div>
                                </td>
                                <td className="font-mono">{alat.stok_tersedia} / {alat.stok_total}</td>
                                <td>
                                  <span className={`status-chip ${alat.kondisi === "Baik" ? "ok" : "warn"}`}>{alat.kondisi}</span>
                                </td>
                                <td className="font-mono" style={{ color: "#991B1B" }}>{formatRupiah(alat.denda_per_hari)}</td>
                                <td>
                                  <span className={`status-chip ${isReady ? "ok" : "err"}`}>{isReady ? "Tersedia" : "Habis"}</span>
                                </td>
                                <td style={{ textAlign: "right" }}>
                                  {isReady ? (
                                    <Link href={actionHref} className="btn-borrow-card" style={{ minHeight: 36 }}>
                                      {user && user.role !== "peminjam" ? "Kelola" : "Pinjam"}
                                    </Link>
                                  ) : (
                                    <span className="status-chip err">Habis</span>
                                  )}
                                </td>
                              </tr>
                            );
                          })}
                        </tbody>
                      </table>
                    </div>
                  </div>
                )}
              </div>
            </div>
          </div>
        </section>
      </main>

      {/* ORGANIC WAVE TRANSITION 4: Catalog -> Navy Footer */}
      <div className="wave-transition is-tall footer-wave-wrap" aria-hidden="true">
        <svg viewBox="0 0 1440 136" preserveAspectRatio="none">
          <path fill="#DBEAFE" fillOpacity="0.72" d="M0,28 C310,96 740,8 1140,54 C1285,70 1380,62 1440,42 L1440,136 L0,136 Z" />
          <path fill="#1E3A8A" fillOpacity="0.18" d="M0,66 C290,18 760,112 1190,48 C1310,30 1390,40 1440,56 L1440,136 L0,136 Z" />
          <path fill="#0F172A" d="M0,84 C360,130 810,36 1210,76 C1320,87 1395,94 1440,82 L1440,136 L0,136 Z" />
        </svg>
      </div>

      {/* 8. INSTITUTIONAL FOOTER */}
      <footer className="site-footer">
        <div className="container-xl">
          <div className="footer-grid">
            <div>
              <a href="#beranda" className="brand-lockup" style={{ color: "#FFFFFF" }}>
                <img src="/images/logo-sarpras.svg" alt="" width={40} height={40} className="brand-logo" />
                <span>
                  <span className="brand-title" style={{ color: "#FFFFFF" }}>Peminjaman Alat</span>
                  <span className="brand-subtitle" style={{ color: "#93C5FD" }}>SMK Telekomunikasi DU</span>
                </span>
              </a>
              <p className="footer-desc">
                Portal resmi Unit Layanan Sarana, Prasarana, dan Laboratorium SMK Telekomunikasi Darul &apos;Ulum. Kompleks Pondok Pesantren Darul &apos;Ulum Peterongan, Jombang, Jawa Timur.
              </p>
            </div>

            <div>
              <h3 className="footer-heading">Navigasi Halaman</h3>
              <ul className="footer-links">
                <li><a href="#beranda">Beranda Utama</a></li>
                <li><a href="#keunggulan">Keunggulan Sistem</a></li>
                <li><a href="#cara-pinjam">Alur Peminjaman</a></li>
                <li><a href="#katalog">Katalog Alat Sekolah</a></li>
              </ul>
            </div>

            <div>
              <h3 className="footer-heading">Akses Pengguna</h3>
              <ul className="footer-links">
                <li><Link href="/login?role=peminjam">Portal Siswa &amp; Guru</Link></li>
                <li><Link href="/login?role=petugas">Portal Petugas Sarpras</Link></li>
                <li><Link href="/login?role=admin">Portal Administrator</Link></li>
              </ul>
            </div>

            <div>
              <h3 className="footer-heading">Ruang Inventaris</h3>
              <ul className="footer-links">
                {DAFTAR_RUANGAN.map((ruang) => (
                  <li key={ruang}>
                    <a
                      href="#katalog"
                      onClick={() => setSelectedRoom(ruang.toLowerCase())}
                    >
                      {ruang}
                    </a>
                  </li>
                ))}
              </ul>
            </div>
          </div>

          <div className="footer-bottom">
            <span>Hak Cipta &copy; {new Date().getFullYear()} Peminjaman Alat SMK Telekomunikasi DU.</span>
            <span>Layanan Ruang Sarpras mengikuti jam kegiatan belajar mengajar aktif sekolah.</span>
          </div>
        </div>
      </footer>
    </>
  );
}
