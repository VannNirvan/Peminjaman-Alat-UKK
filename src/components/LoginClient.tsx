"use client";

import Link from "next/link";
import { useActionState, useRef, useState } from "react";
import { loginAction, type LoginActionState } from "@/app/actions";
import type { FlashMessage } from "@/lib/flash";

interface LoginClientProps {
  initialRole: string;
  flash: FlashMessage | null;
}

const initialState: LoginActionState = {};

export function LoginClient({ initialRole, flash }: LoginClientProps) {
  const defaultUsername =
    initialRole === "admin"
      ? "admin"
      : initialRole === "petugas"
      ? "petugas"
      : initialRole === "peminjam" || initialRole === "siswa"
      ? "peminjam"
      : "";

  const [username, setUsername] = useState(defaultUsername);
  const [password, setPassword] = useState("");
  const [showPw, setShowPw] = useState(false);
  const formRef = useRef<HTMLFormElement>(null);

  const [state, formAction, isPending] = useActionState(loginAction, initialState);

  const fillCredential = (u: string, p: string) => {
    setUsername(u);
    setPassword(p);
  };

  const loginDirect = (u: string, p: string) => {
    setUsername(u);
    setPassword(p);
    setTimeout(() => {
      formRef.current?.requestSubmit();
    }, 20);
  };

  return (
    <main className="auth-grid">
      <section className="auth-form-pane" aria-labelledby="loginTitle">
        <div className="auth-shell">
          <div className="auth-topbar">
            <Link href="/" className="brand-lockup">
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
            </Link>

            <Link href="/" className="btn-back-home">
              <span>&larr; Beranda</span>
            </Link>
          </div>

          {(initialRole === "peminjam" || initialRole === "siswa") && (
            <div className="role-context-pill" style={{ backgroundColor: "#EFF6FF", color: "#1D4ED8", border: "1px solid #BFDBFE" }}>
              Portal Peminjam (Siswa &amp; Guru)
            </div>
          )}
          {initialRole === "petugas" && (
            <div className="role-context-pill" style={{ backgroundColor: "#ECFDF5", color: "#065F46", border: "1px solid #A7F3D0" }}>
              Portal Operasional Petugas Sarpras
            </div>
          )}
          {initialRole === "admin" && (
            <div className="role-context-pill" style={{ backgroundColor: "#FFFBEB", color: "#92400E", border: "1px solid #FDE68A" }}>
              Portal Pengelola Administrator
            </div>
          )}

          <h1 id="loginTitle" style={{ fontSize: "1.8rem", marginBottom: "0.35rem" }}>
            Masuk ke Sistem
          </h1>
          <p style={{ fontSize: "0.94rem", color: "var(--text-muted)", marginBottom: "1.45rem" }}>
            Masukkan kredensial akun sekolah Anda untuk mengakses layanan inventaris dan sirkulasi peminjaman alat.
          </p>

          {flash && (
            <div className={`notice-box ${flash.type === "success" ? "notice-ok" : "notice-err"}`} role="status">
              {flash.text}
            </div>
          )}

          {state.error && (
            <div className="notice-box notice-err" role="alert">
              {state.error}
            </div>
          )}

          <form ref={formRef} action={formAction}>
            <div className="field-group">
              <label htmlFor="username" className="field-label">
                Username Akun
              </label>
              <div className="field-wrap">
                <svg className="field-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <circle cx="12" cy="8" r="4" stroke="currentColor" strokeWidth="2.2" />
                  <path d="M5 20C5 16.7 8.1 14 12 14C15.9 14 19 16.7 19 20" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" />
                </svg>
                <input
                  type="text"
                  id="username"
                  name="username"
                  className="field-input"
                  value={username}
                  onChange={(e) => setUsername(e.target.value)}
                  autoComplete="username"
                  placeholder="Contoh: peminjam, petugas, atau admin"
                  required
                />
              </div>
            </div>

            <div className="field-group">
              <label htmlFor="password" className="field-label">
                Kata Sandi
              </label>
              <div className="field-wrap">
                <svg className="field-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <rect x="5" y="11" width="14" height="10" rx="2.5" stroke="currentColor" strokeWidth="2.2" />
                  <path d="M8 11V7.5C8 5.3 9.8 3.5 12 3.5C14.2 3.5 16 5.3 16 7.5V11" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" />
                </svg>
                <input
                  type={showPw ? "text" : "password"}
                  id="password"
                  name="password"
                  className="field-input"
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  autoComplete="current-password"
                  placeholder="Masukkan kata sandi akun"
                  required
                />
                <button
                  type="button"
                  className="btn-pw-toggle"
                  onClick={() => setShowPw((v) => !v)}
                  aria-label="Tampilkan atau sembunyikan kata sandi"
                >
                  {showPw ? (
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M3 3L21 21M10.6 10.6C10.2 11 10 11.5 10 12C10 13.1 10.9 14 12 14C12.5 14 13 13.8 13.4 13.4M6.5 6.7C4.8 8 3.4 9.8 2.5 12C4.5 16.5 8 19 12 19C13.8 19 15.5 18.5 17 17.5M12 5C16 5 19.5 7.5 21.5 12C20.9 13.4 20.1 14.6 19.1 15.6" stroke="currentColor" strokeWidth="2.1" strokeLinecap="round" strokeLinejoin="round" />
                    </svg>
                  ) : (
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M2.5 12C4.5 7.5 8 5 12 5C16 5 19.5 7.5 21.5 12C19.5 16.5 16 19 12 19C8 19 4.5 16.5 2.5 12Z" stroke="currentColor" strokeWidth="2.1" strokeLinejoin="round" />
                      <circle cx="12" cy="12" r="3" stroke="currentColor" strokeWidth="2.1" />
                    </svg>
                  )}
                </button>
              </div>
            </div>

            <div style={{ display: "flex", alignItems: "center", gap: "0.5rem", marginBottom: "1.3rem" }}>
              <input type="checkbox" name="remember" id="remember" style={{ width: 18, height: 18, accentColor: "var(--primary)" }} />
              <label htmlFor="remember" style={{ fontSize: "0.88rem", fontWeight: 600, color: "var(--text-body)" }}>
                Tetap masuk pada perangkat ini
              </label>
            </div>

            <button
              type="submit"
              disabled={isPending}
              className="btn-editorial-primary"
              style={{ width: "100%", minHeight: 48 }}
            >
              <span>{isPending ? "Memverifikasi Akun..." : "Masuk ke Dashboard"}</span>
              {!isPending && (
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M5 12H19M13 6L19 12L13 18" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round" />
                </svg>
              )}
            </button>
          </form>

          {/* Akun Uji Coba Evaluasi UKK */}
          <div className="demo-card">
            <div className="demo-head">
              <span>Akun Uji Coba Evaluasi UKK</span>
              <span style={{ fontSize: "0.72rem", fontWeight: 700, padding: "0.18rem 0.55rem", borderRadius: 6, background: "#FFFFFF", color: "var(--primary)", border: "1px solid var(--sky-border)" }}>
                Klik Masuk Cepat
              </span>
            </div>

            {[
              { code: "SW", role: "peminjam", name: "Peminjam (Siswa & Guru)", user: "peminjam", bg: "#EFF6FF", fg: "#2563EB" },
              { code: "PT", role: "petugas", name: "Petugas Sarpras", user: "petugas", bg: "#ECFDF5", fg: "#059669" },
              { code: "AD", role: "admin", name: "Administrator Sistem", user: "admin", bg: "#FFFBEB", fg: "#B45309" },
            ].map((acc) => (
              <div
                key={acc.role}
                className={`demo-row ${initialRole === acc.role ? "is-selected" : ""}`}
              >
                <div style={{ display: "flex", alignItems: "center", gap: "0.65rem", minWidth: 0 }}>
                  <span className="demo-badge" style={{ backgroundColor: acc.bg, color: acc.fg }}>
                    {acc.code}
                  </span>
                  <div>
                    <div style={{ fontSize: "0.84rem", fontWeight: 800 }}>{acc.name}</div>
                    <div className="font-mono" style={{ fontSize: "0.74rem", color: "var(--text-muted)" }}>
                      {acc.user} / password123
                    </div>
                  </div>
                </div>
                <div style={{ display: "flex", gap: "0.35rem" }}>
                  <button type="button" className="btn-demo-fill" onClick={() => fillCredential(acc.user, "password123")}>
                    Isi
                  </button>
                  <button type="button" className="btn-demo-go" disabled={isPending} onClick={() => loginDirect(acc.user, "password123")}>
                    Masuk
                  </button>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      <aside className="auth-visual-pane" aria-label="Ringkasan portal Peminjaman Alat SMK Telekomunikasi DU">
        <div className="showcase-glass-card">
          <div className="showcase-img-wrap">
            <img
              src="/images/hero-inventaris-3d.jpg"
              alt="Ilustrasi 3D peralatan laboratorium dan inventaris sekolah SMK Telekomunikasi DU"
              width={560}
              height={420}
              fetchPriority="high"
            />
          </div>
          <h2 style={{ fontSize: "1.3rem", marginBottom: "0.45rem" }}>
            Sirkulasi Inventaris Sekolah yang Tertib &amp; Terukur
          </h2>
          <p style={{ fontSize: "0.92rem", color: "var(--text-body)" }}>
            Cek stok proyektor kelas, mikroskop laboratorium IPA, perlengkapan olahraga, hingga pantau jadwal pengembalian secara langsung sesuai peran Anda di sekolah.
          </p>
          <div style={{ display: "flex", flexWrap: "wrap", gap: "0.5rem", marginTop: "1rem" }}>
            {["Multi-Role Otomatis", "Trigger Stok Real-Time", "Laporan Resmi PDF"].map((tag) => (
              <span
                key={tag}
                style={{
                  fontSize: "0.78rem",
                  fontWeight: 700,
                  padding: "0.3rem 0.7rem",
                  borderRadius: 8,
                  backgroundColor: "var(--primary-soft)",
                  color: "var(--primary-deep)",
                  border: "1px solid var(--sky-mid)",
                }}
              >
                {tag}
              </span>
            ))}
          </div>
        </div>
      </aside>
    </main>
  );
}
