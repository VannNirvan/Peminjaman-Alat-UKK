import type { Metadata } from "next";
import "./globals.css";

export const metadata: Metadata = {
  title: "Peminjaman Alat SMK Telekomunikasi DU",
  description:
    "Sistem Informasi Peminjaman Inventaris SMK Telekomunikasi DU untuk memantau stok peralatan sekolah, mengajukan peminjaman kelas maupun laboratorium, dan mencatat pengembalian secara transparan.",
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="id">
      <head>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
        <link
          href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet"
        />
      </head>
      <body>{children}</body>
    </html>
  );
}
