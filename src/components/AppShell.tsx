"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { useEffect, useState } from "react";
import { logoutAction } from "@/app/actions";
import type { SessionUser } from "@/lib/auth";
import type { FlashMessage } from "@/lib/flash";
import { getInitials, roleLabelId } from "@/lib/helpers";

interface AppShellProps {
  user: SessionUser;
  title: string;
  todayLabel: string;
  flash?: FlashMessage | null;
  children: React.ReactNode;
}

interface NavGroup {
  heading: string;
  items: { href: string; label: string; exact?: boolean; icon: React.ReactNode }[];
}

export function AppShell({ user, title, todayLabel, flash, children }: AppShellProps) {
  const pathname = usePathname();
  const [sidebarOpen, setSidebarOpen] = useState(false);
  const [profileOpen, setProfileOpen] = useState(false);
  const [toast, setToast] = useState<FlashMessage | null>(flash ?? null);

  useEffect(() => {
    setToast(flash ?? null);
  }, [flash]);

  useEffect(() => {
    if (!toast) return;
    const t = setTimeout(() => setToast(null), 5000);
    return () => clearTimeout(t);
  }, [toast]);

  useEffect(() => {
    const onKey = (e: KeyboardEvent) => {
      if (e.key === "Escape") {
        setSidebarOpen(false);
        setProfileOpen(false);
      }
    };
    window.addEventListener("keydown", onKey);
    return () => window.removeEventListener("keydown", onKey);
  }, []);

  const initials = getInitials(user.nama_lengkap);
  const roleLabel = roleLabelId(user.role);
  const homeHref = `/${user.role}/dashboard`;

  const navGroups: NavGroup[] =
    user.role === "admin"
      ? [
          {
            heading: "Menu Utama",
            items: [
              {
                href: "/admin/dashboard",
                label: "Dashboard Utama",
                exact: true,
                icon: (
                  <svg className="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="3" y="3" width="8" height="9" rx="2.2" fill="currentColor" fillOpacity="0.18" stroke="currentColor" strokeWidth="2" />
                    <rect x="13" y="3" width="8" height="5" rx="2" stroke="currentColor" strokeWidth="2" />
                    <rect x="13" y="10" width="8" height="11" rx="2.2" fill="currentColor" fillOpacity="0.18" stroke="currentColor" strokeWidth="2" />
                    <rect x="3" y="14" width="8" height="7" rx="2" stroke="currentColor" strokeWidth="2" />
                  </svg>
                ),
              },
            ],
          },
          {
            heading: "Master Data",
            items: [
              {
                href: "/admin/alat",
                label: "Inventaris Alat",
                icon: (
                  <svg className="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M12 3L20 7.5V16.5L12 21L4 16.5V7.5L12 3Z" fill="currentColor" fillOpacity="0.16" stroke="currentColor" strokeWidth="2" strokeLinejoin="round" />
                    <path d="M4 7.5L12 12L20 7.5M12 12V21" stroke="currentColor" strokeWidth="2" />
                  </svg>
                ),
              },
              {
                href: "/admin/kategori",
                label: "Kategori Alat",
                icon: (
                  <svg className="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M3.5 6.5C3.5 5.4 4.4 4.5 5.5 4.5H9.6L11.6 6.8H18.5C19.6 6.8 20.5 7.7 20.5 8.8V17.5C20.5 18.6 19.6 19.5 18.5 19.5H5.5C4.4 19.5 3.5 18.6 3.5 17.5V6.5Z" fill="currentColor" fillOpacity="0.16" stroke="currentColor" strokeWidth="2" strokeLinejoin="round" />
                  </svg>
                ),
              },
              {
                href: "/admin/users",
                label: "Hak Akses Pengguna",
                icon: (
                  <svg className="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="9.5" cy="8" r="3.5" fill="currentColor" fillOpacity="0.18" stroke="currentColor" strokeWidth="2" />
                    <path d="M3.5 19.5C3.5 16.4 6.1 14 9.5 14C12.9 14 15.5 16.4 15.5 19.5" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
                  </svg>
                ),
              },
            ],
          },
          {
            heading: "Sirkulasi Peminjaman",
            items: [
              {
                href: "/admin/peminjaman",
                label: "Data Peminjaman",
                icon: (
                  <svg className="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="4" y="4" width="16" height="17" rx="2.5" fill="currentColor" fillOpacity="0.15" stroke="currentColor" strokeWidth="2" />
                    <path d="M8 2.5V5.5M16 2.5V5.5M4 9H20M8 13.5H13" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
                  </svg>
                ),
              },
              {
                href: "/admin/pengembalian",
                label: "Pengembalian & Denda",
                icon: (
                  <svg className="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4.5 12C4.5 7.86 7.86 4.5 12 4.5C15.1 4.5 17.76 6.38 18.9 9.06" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
                    <path d="M19.5 12C19.5 16.14 16.14 19.5 12 19.5C8.9 19.5 6.24 17.62 5.1 14.94" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
                  </svg>
                ),
              },
            ],
          },
          {
            heading: "Laporan & Riwayat",
            items: [
              {
                href: "/admin/logs",
                label: "Riwayat Aktivitas",
                icon: (
                  <svg className="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="8.5" fill="currentColor" fillOpacity="0.15" stroke="currentColor" strokeWidth="2" />
                    <path d="M12 7.5V12L15 14" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
                  </svg>
                ),
              },
            ],
          },
        ]
      : user.role === "petugas"
      ? [
          {
            heading: "Menu Utama",
            items: [
              {
                href: "/petugas/dashboard",
                label: "Dashboard Utama",
                exact: true,
                icon: (
                  <svg className="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="3" y="3" width="8" height="9" rx="2.2" fill="currentColor" fillOpacity="0.18" stroke="currentColor" strokeWidth="2" />
                    <rect x="13" y="3" width="8" height="5" rx="2" stroke="currentColor" strokeWidth="2" />
                    <rect x="13" y="10" width="8" height="11" rx="2.2" fill="currentColor" fillOpacity="0.18" stroke="currentColor" strokeWidth="2" />
                    <rect x="3" y="14" width="8" height="7" rx="2" stroke="currentColor" strokeWidth="2" />
                  </svg>
                ),
              },
            ],
          },
          {
            heading: "Sirkulasi Peminjaman",
            items: [
              {
                href: "/petugas/persetujuan",
                label: "Persetujuan Pinjam",
                icon: (
                  <svg className="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="5" y="4" width="14" height="17" rx="2.5" fill="currentColor" fillOpacity="0.16" stroke="currentColor" strokeWidth="2" />
                    <path d="M9 12.5L11.2 14.7L15.2 10.5" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" />
                  </svg>
                ),
              },
              {
                href: "/petugas/pengembalian",
                label: "Pengembalian & Denda",
                icon: (
                  <svg className="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4.5 12C4.5 7.86 7.86 4.5 12 4.5C15.1 4.5 17.76 6.38 18.9 9.06" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
                    <path d="M19.5 12C19.5 16.14 16.14 19.5 12 19.5C8.9 19.5 6.24 17.62 5.1 14.94" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
                  </svg>
                ),
              },
            ],
          },
          {
            heading: "Laporan Resmi",
            items: [
              {
                href: "/petugas/laporan",
                label: "Cetak Laporan",
                icon: (
                  <svg className="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M7 8V4.5H17V8" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" />
                    <rect x="4" y="8" width="16" height="8.5" rx="2" fill="currentColor" fillOpacity="0.16" stroke="currentColor" strokeWidth="2" />
                    <rect x="7.5" y="14" width="9" height="6" rx="1" fill="#FFFFFF" stroke="currentColor" strokeWidth="2" />
                  </svg>
                ),
              },
            ],
          },
        ]
      : [
          {
            heading: "Menu Utama",
            items: [
              {
                href: "/peminjam/dashboard",
                label: "Dashboard Utama",
                exact: true,
                icon: (
                  <svg className="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="3" y="3" width="8" height="9" rx="2.2" fill="currentColor" fillOpacity="0.18" stroke="currentColor" strokeWidth="2" />
                    <rect x="13" y="3" width="8" height="5" rx="2" stroke="currentColor" strokeWidth="2" />
                    <rect x="13" y="10" width="8" height="11" rx="2.2" fill="currentColor" fillOpacity="0.18" stroke="currentColor" strokeWidth="2" />
                    <rect x="3" y="14" width="8" height="7" rx="2" stroke="currentColor" strokeWidth="2" />
                  </svg>
                ),
              },
              {
                href: "/peminjam/alat",
                label: "Katalog Alat Sekolah",
                icon: (
                  <svg className="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="11" cy="11" r="6.5" fill="currentColor" fillOpacity="0.16" stroke="currentColor" strokeWidth="2" />
                    <path d="M16 16L20.5 20.5" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" />
                  </svg>
                ),
              },
            ],
          },
          {
            heading: "Sirkulasi Peminjaman",
            items: [
              {
                href: "/peminjam/pinjam/tambah",
                label: "Ajukan Peminjaman",
                exact: true,
                icon: (
                  <svg className="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="8.5" fill="currentColor" fillOpacity="0.16" stroke="currentColor" strokeWidth="2" />
                    <path d="M12 8.5V15.5M8.5 12H15.5" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" />
                  </svg>
                ),
              },
              {
                href: "/peminjam/kembali",
                label: "Barang Dipinjam",
                icon: (
                  <svg className="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M12 3L20 7.5V16.5L12 21L4 16.5V7.5L12 3Z" fill="currentColor" fillOpacity="0.16" stroke="currentColor" strokeWidth="2" strokeLinejoin="round" />
                    <path d="M8.8 12.2L11 14.4L15.4 9.8" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" />
                  </svg>
                ),
              },
              {
                href: "/peminjam/pinjam",
                label: "Riwayat Peminjaman",
                exact: true,
                icon: (
                  <svg className="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="8.5" fill="currentColor" fillOpacity="0.15" stroke="currentColor" strokeWidth="2" />
                    <path d="M12 7.5V12L15 14" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
                  </svg>
                ),
              },
            ],
          },
        ];

  const isActive = (href: string, exact?: boolean) => {
    if (exact) return pathname === href;
    return pathname === href || pathname.startsWith(`${href}/`);
  };

  const quickCta =
    user.role === "admin"
      ? { href: "/admin/alat/create", label: "Tambah Alat" }
      : user.role === "petugas"
      ? { href: "/petugas/persetujuan", label: "Cek Pengajuan" }
      : { href: "/peminjam/pinjam/tambah", label: "Pinjam Alat" };

  return (
    <div className="app-shell">
      <a href="#mainContent" className="skip-link">
        Langsung ke konten utama
      </a>

      {toast && (
        <div className="toast-floating-container" role="status" aria-live="polite">
          <div className={`toast-card ${toast.type === "success" ? "is-success" : "is-error"}`}>
            <div style={{ flex: 1 }}>
              <div
                style={{
                  fontWeight: 800,
                  fontSize: "0.9rem",
                  color: toast.type === "success" ? "#065F46" : "#991B1B",
                }}
              >
                {toast.type === "success" ? "Berhasil" : "Perhatian"}
              </div>
              <div style={{ fontSize: "0.85rem", color: "#334155", marginTop: "2px" }}>
                {toast.text}
              </div>
            </div>
            <button
              type="button"
              onClick={() => setToast(null)}
              aria-label="Tutup notifikasi"
              style={{
                border: "none",
                background: "transparent",
                color: "#475569",
                fontWeight: 800,
                fontSize: "1rem",
                padding: "0 4px",
              }}
            >
              ×
            </button>
          </div>
        </div>
      )}

      {sidebarOpen && (
        <div
          className="sidebar-backdrop"
          aria-hidden="true"
          onClick={() => setSidebarOpen(false)}
        />
      )}

      <aside className={`app-sidebar ${sidebarOpen ? "is-open" : ""}`} aria-label="Bilah Samping Aplikasi">
        <div style={{ display: "flex", flexDirection: "column", flex: 1, overflow: "hidden" }}>
          <Link href={homeHref} className="sidebar-brand" onClick={() => setSidebarOpen(false)}>
            <img
              src="/images/logo-sarpras.svg"
              alt="Logo Peminjaman Alat SMK Telekomunikasi DU"
              width={38}
              height={38}
              style={{ width: 38, height: 38, borderRadius: 10, flexShrink: 0 }}
            />
            <div style={{ minWidth: 0 }}>
              <div className="sidebar-brand-title">Peminjaman Alat</div>
              <div className="sidebar-brand-sub">SMK Telekomunikasi DU</div>
            </div>
          </Link>

          <nav className="sidebar-nav" aria-label="Navigasi Utama">
            <ul className="sidebar-menu">
              {navGroups.map((group) => (
                <li key={group.heading}>
                  <div className="menu-header">{group.heading}</div>
                  <ul className="sidebar-menu">
                    {group.items.map((item) => {
                      const active = isActive(item.href, item.exact);
                      return (
                        <li key={item.href} className="menu-item">
                          <Link
                            href={item.href}
                            className={`menu-link ${active ? "active" : ""}`}
                            aria-current={active ? "page" : undefined}
                            onClick={() => setSidebarOpen(false)}
                          >
                            {item.icon}
                            <span>{item.label}</span>
                          </Link>
                        </li>
                      );
                    })}
                  </ul>
                </li>
              ))}
            </ul>
          </nav>
        </div>

        <div className="sidebar-footer">
          <div className="user-card-compact">
            <div style={{ display: "flex", alignItems: "center", gap: "0.6rem", minWidth: 0 }}>
              <div className="user-avatar" aria-hidden="true">
                {initials}
              </div>
              <div style={{ minWidth: 0 }}>
                <div
                  style={{
                    fontWeight: 800,
                    fontSize: "0.85rem",
                    whiteSpace: "nowrap",
                    overflow: "hidden",
                    textOverflow: "ellipsis",
                  }}
                >
                  {user.nama_lengkap}
                </div>
                <div style={{ fontSize: "0.75rem", fontWeight: 600, color: "#475569" }}>
                  {roleLabel}
                </div>
              </div>
            </div>
            <form action={logoutAction}>
              <button
                type="submit"
                className="btn-logout-sidebar"
                aria-label="Keluar dari sistem"
                title="Keluar dari Sistem"
              >
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M10 5H6.5C5.4 5 4.5 5.9 4.5 7V17C4.5 18.1 5.4 19 6.5 19H10" stroke="currentColor" strokeWidth="2" strokeLinecap="round" />
                  <path d="M14.5 16L19.5 12L14.5 8M19 12H9.5" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" />
                </svg>
              </button>
            </form>
          </div>
        </div>
      </aside>

      <div className="app-main-wrapper">
        <header className="app-topbar">
          <div style={{ display: "flex", alignItems: "center", gap: "0.85rem", minWidth: 0 }}>
            <button
              type="button"
              className="btn-toggle-sidebar"
              aria-expanded={sidebarOpen}
              onClick={() => setSidebarOpen((v) => !v)}
            >
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 7H20M4 12H20M4 17H14" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" />
              </svg>
              <span>Menu</span>
            </button>
            <div style={{ minWidth: 0 }}>
              <div className="topbar-breadcrumb">
                <span>Portal Sarpras</span>
                <span>&rsaquo;</span>
                <span style={{ color: "var(--primary)", fontWeight: 700 }}>{title}</span>
              </div>
              <h1 className="topbar-title">{title}</h1>
            </div>
          </div>

          <div style={{ display: "flex", alignItems: "center", gap: "0.7rem", flexShrink: 0 }}>
            <div className="topbar-date-chip">
              <span>{todayLabel}</span>
            </div>

            <Link
              href={quickCta.href}
              className="btn-primary-action"
              style={{ minHeight: 40, padding: "0.45rem 0.95rem", fontSize: "0.84rem" }}
            >
              <span>+ {quickCta.label}</span>
            </Link>

            <div style={{ position: "relative" }}>
              <button
                type="button"
                onClick={() => setProfileOpen((v) => !v)}
                aria-expanded={profileOpen}
                aria-label={`Menu akun ${user.nama_lengkap}`}
                style={{
                  background: "#FFFFFF",
                  border: "1px solid var(--border)",
                  borderRadius: 12,
                  minHeight: 42,
                  padding: "0.28rem 0.65rem 0.28rem 0.35rem",
                  display: "inline-flex",
                  alignItems: "center",
                  gap: "0.55rem",
                }}
              >
                <div className="user-avatar" style={{ width: 32, height: 32, fontSize: "0.78rem" }} aria-hidden="true">
                  {initials}
                </div>
                <span style={{ fontSize: "0.82rem", fontWeight: 700, color: "var(--navy)" }}>
                  {user.username}
                </span>
              </button>

              {profileOpen && (
                <div
                  style={{
                    position: "absolute",
                    right: 0,
                    top: "calc(100% + 8px)",
                    width: 230,
                    background: "#FFFFFF",
                    border: "1px solid var(--border)",
                    borderRadius: 13,
                    boxShadow: "0 14px 32px rgba(15, 23, 42, 0.12)",
                    padding: "0.5rem 0",
                    zIndex: 1050,
                  }}
                >
                  <div style={{ padding: "0.6rem 0.95rem", borderBottom: "1px solid var(--border)" }}>
                    <div style={{ fontWeight: 800, fontSize: "0.87rem" }}>{user.nama_lengkap}</div>
                    <div style={{ fontSize: "0.77rem", color: "#475569" }}>
                      {user.username} ({roleLabel})
                    </div>
                  </div>
                  <Link
                    href="/"
                    onClick={() => setProfileOpen(false)}
                    style={{
                      display: "block",
                      padding: "0.55rem 0.95rem",
                      fontSize: "0.85rem",
                      fontWeight: 700,
                      color: "var(--navy)",
                      textDecoration: "none",
                    }}
                  >
                    Lihat Halaman Depan
                  </Link>
                  <form action={logoutAction}>
                    <button
                      type="submit"
                      style={{
                        width: "100%",
                        textAlign: "left",
                        border: "none",
                        background: "transparent",
                        padding: "0.55rem 0.95rem",
                        fontSize: "0.85rem",
                        fontWeight: 700,
                        color: "#991B1B",
                      }}
                    >
                      Keluar dari Sistem
                    </button>
                  </form>
                </div>
              )}
            </div>
          </div>
        </header>

        <main className="app-content" id="mainContent">
          {children}
        </main>

        <footer className="app-footer">
          <div>
            Hak Cipta {new Date().getFullYear()} <strong>Peminjaman Alat SMK Telekomunikasi DU</strong>
          </div>
          <div>Unit Sarana dan Prasarana Sekolah</div>
        </footer>
      </div>
    </div>
  );
}
