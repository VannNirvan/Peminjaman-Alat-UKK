"use client";

import Link from "next/link";

export function PrintToolbar() {
  return (
    <div
      className="no-print"
      style={{
        fontFamily: "var(--font-sans)",
        border: "1px solid #E2E8F0",
        borderRadius: 10,
        background: "#F8FAFC",
        padding: "0.85rem 1.15rem",
        marginBottom: "1.5rem",
        display: "flex",
        justifyContent: "space-between",
        alignItems: "center",
        flexWrap: "wrap",
        gap: "0.75rem",
      }}
    >
      <div>
        <div style={{ fontWeight: 800, fontSize: "0.95rem", color: "#0F172A" }}>
          Pratinjau Cetak Laporan Resmi
        </div>
        <div style={{ fontSize: "0.82rem", color: "#475569" }}>
          Gunakan opsi cetak peramban atau simpan langsung sebagai dokumen PDF resmi.
        </div>
      </div>
      <div style={{ display: "flex", gap: "0.5rem" }}>
        <button type="button" onClick={() => window.print()} className="btn-primary-action" style={{ minHeight: 38, fontSize: "0.84rem" }}>
          Cetak / Simpan PDF
        </button>
        <Link href="/petugas/laporan" className="btn-outline-action" style={{ minHeight: 38, fontSize: "0.84rem" }}>
          Kembali
        </Link>
      </div>
    </div>
  );
}
