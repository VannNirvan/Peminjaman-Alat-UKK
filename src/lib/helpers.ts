export const DAFTAR_RUANGAN = [
  "Ruang Multimedia & Kelas",
  "Laboratorium IPA & Sains",
  "Gudang Olahraga & Lapangan",
  "Aula & Ruang Kesenian",
] as const;

export function resolveRuangan(kategori = "", nama = ""): string {
  const gabung = `${kategori} ${nama}`.toLowerCase();

  if (
    gabung.includes("laboratorium") ||
    gabung.includes("ipa") ||
    gabung.includes("sains") ||
    gabung.includes("mikroskop") ||
    gabung.includes("neraca") ||
    gabung.includes("anatomi")
  ) {
    return "Laboratorium IPA & Sains";
  }
  if (
    gabung.includes("olahraga") ||
    gabung.includes("penjaskes") ||
    gabung.includes("basket") ||
    gabung.includes("futsal") ||
    gabung.includes("raket") ||
    gabung.includes("stopwatch")
  ) {
    return "Gudang Olahraga & Lapangan";
  }
  if (
    gabung.includes("kesenian") ||
    gabung.includes("upacara") ||
    gabung.includes("megaphone") ||
    gabung.includes("keyboard") ||
    gabung.includes("kabel")
  ) {
    return "Aula & Ruang Kesenian";
  }
  if (
    gabung.includes("multimedia") ||
    gabung.includes("kelas") ||
    gabung.includes("proyektor") ||
    gabung.includes("layar") ||
    gabung.includes("presenter") ||
    gabung.includes("speaker")
  ) {
    return "Ruang Multimedia & Kelas";
  }

  return kategori ? `Ruang ${kategori}` : "Ruang Sarpras Utama";
}

export function resolveImageUrl(nama = "", kategori = ""): string {
  const namaLower = nama.toLowerCase();
  const katLower = kategori.toLowerCase();

  if (namaLower.includes("layar") || namaLower.includes("tripod") || namaLower.includes("screen")) {
    return "/images/alat/layar.jpg";
  }
  if (namaLower.includes("proyektor") || namaLower.includes("infocus") || namaLower.includes("epson")) {
    return "/images/alat/proyektor.jpg";
  }
  if (
    namaLower.includes("laser") ||
    namaLower.includes("presenter") ||
    namaLower.includes("pointer") ||
    namaLower.includes("logitech")
  ) {
    return "/images/alat/laser.jpg";
  }
  if (namaLower.includes("megaphone") || namaLower.includes("toa") || namaLower.includes("pengeras")) {
    return "/images/alat/megaphone.jpg";
  }
  if (namaLower.includes("speaker") || namaLower.includes("audio") || namaLower.includes("mic")) {
    return "/images/alat/speaker.jpg";
  }
  if (namaLower.includes("basket") || namaLower.includes("molten")) {
    return "/images/alat/basket.jpg";
  }
  if (
    namaLower.includes("futsal") ||
    namaLower.includes("sepak") ||
    namaLower.includes("mikasa") ||
    namaLower.includes("bola")
  ) {
    return "/images/alat/futsal.jpg";
  }
  if (
    namaLower.includes("raket") ||
    namaLower.includes("bulutangkis") ||
    namaLower.includes("badminton") ||
    namaLower.includes("yonex")
  ) {
    return "/images/alat/raket.jpg";
  }
  if (namaLower.includes("stopwatch") || namaLower.includes("timer") || namaLower.includes("casio")) {
    return "/images/alat/stopwatch.jpg";
  }
  if (
    namaLower.includes("mikroskop") ||
    namaLower.includes("binokuler") ||
    namaLower.includes("monokuler")
  ) {
    return "/images/alat/mikroskop.jpg";
  }
  if (namaLower.includes("neraca") || namaLower.includes("timbangan") || namaLower.includes("ohaus")) {
    return "/images/alat/neraca.jpg";
  }
  if (
    namaLower.includes("anatomi") ||
    namaLower.includes("rangka") ||
    namaLower.includes("torso") ||
    namaLower.includes("kerangka")
  ) {
    return "/images/alat/anatomi.jpg";
  }
  if (
    namaLower.includes("keyboard") ||
    namaLower.includes("yamaha") ||
    namaLower.includes("piano") ||
    namaLower.includes("musik")
  ) {
    return "/images/alat/keyboard.jpg";
  }
  if (
    namaLower.includes("kabel") ||
    namaLower.includes("listrik") ||
    namaLower.includes("roll") ||
    namaLower.includes("terminal")
  ) {
    return "/images/alat/kabel.jpg";
  }
  if (
    namaLower.includes("kamera") ||
    namaLower.includes("dslr") ||
    namaLower.includes("canon") ||
    namaLower.includes("sony")
  ) {
    return "/images/alat/kamera.jpg";
  }
  if (
    namaLower.includes("laptop") ||
    namaLower.includes("komputer") ||
    namaLower.includes("chromebook")
  ) {
    return "/images/alat/laptop.jpg";
  }
  if (namaLower.includes("globe") || namaLower.includes("peta") || namaLower.includes("atlas")) {
    return "/images/alat/globe.jpg";
  }
  if (namaLower.includes("buku") || namaLower.includes("modul") || namaLower.includes("ensiklopedia")) {
    return "/images/alat/buku.jpg";
  }

  if (katLower.includes("multimedia")) return "/images/alat/proyektor.jpg";
  if (katLower.includes("olahraga") || katLower.includes("penjaskes")) return "/images/alat/basket.jpg";
  if (katLower.includes("laboratorium") || katLower.includes("ipa") || katLower.includes("sains")) {
    return "/images/alat/mikroskop.jpg";
  }
  if (katLower.includes("kesenian") || katLower.includes("upacara")) return "/images/alat/keyboard.jpg";

  return "/images/alat/proyektor.jpg";
}

export function formatRupiah(amount: number | string | null | undefined): string {
  const num = Number(amount ?? 0);
  if (!Number.isFinite(num)) return "Rp 0";
  return "Rp " + Math.round(num).toLocaleString("id-ID");
}

export function formatDateId(dateInput: Date | string | null | undefined, longMonth = false): string {
  if (!dateInput) return "-";
  const d = typeof dateInput === "string" ? new Date(dateInput) : dateInput;
  if (Number.isNaN(d.getTime())) return String(dateInput);
  return new Intl.DateTimeFormat("id-ID", {
    day: "2-digit",
    month: longMonth ? "long" : "short",
    year: "numeric",
    timeZone: "Asia/Jakarta",
  }).format(d);
}

export function formatDateSlash(dateInput: Date | string | null | undefined): string {
  if (!dateInput) return "-";
  const d = typeof dateInput === "string" ? new Date(dateInput) : dateInput;
  if (Number.isNaN(d.getTime())) return String(dateInput);
  return new Intl.DateTimeFormat("id-ID", {
    day: "2-digit",
    month: "2-digit",
    year: "numeric",
    timeZone: "Asia/Jakarta",
  }).format(d);
}

export function formatTodayHeader(): string {
  return new Intl.DateTimeFormat("id-ID", {
    weekday: "long",
    day: "2-digit",
    month: "short",
    year: "numeric",
    timeZone: "Asia/Jakarta",
  }).format(new Date());
}

export function formatRelativeTimeId(dateInput: Date | string | null | undefined): string {
  if (!dateInput) return "-";
  const d = typeof dateInput === "string" ? new Date(dateInput) : dateInput;
  if (Number.isNaN(d.getTime())) return "-";
  const diffSec = Math.round((Date.now() - d.getTime()) / 1000);
  if (diffSec < 60) return "Baru saja";
  const diffMin = Math.floor(diffSec / 60);
  if (diffMin < 60) return `${diffMin} menit lalu`;
  const diffHour = Math.floor(diffMin / 60);
  if (diffHour < 24) return `${diffHour} jam lalu`;
  const diffDay = Math.floor(diffHour / 24);
  if (diffDay < 30) return `${diffDay} hari lalu`;
  return formatDateId(d);
}

export function todayIsoDate(): string {
  const parts = new Intl.DateTimeFormat("en-CA", {
    timeZone: "Asia/Jakarta",
    year: "numeric",
    month: "2-digit",
    day: "2-digit",
  }).formatToParts(new Date());
  const y = parts.find((p) => p.type === "year")?.value ?? "2026";
  const m = parts.find((p) => p.type === "month")?.value ?? "01";
  const d = parts.find((p) => p.type === "day")?.value ?? "01";
  return `${y}-${m}-${d}`;
}

export function toIsoDateString(val: Date | string | null | undefined): string {
  if (!val) return todayIsoDate();
  if (typeof val === "string") return val.slice(0, 10);
  return val.toISOString().slice(0, 10);
}

export function diffDaysFromToday(tglRencana: Date | string): number {
  const today = new Date(`${todayIsoDate()}T00:00:00Z`);
  const target = new Date(`${toIsoDateString(tglRencana)}T00:00:00Z`);
  return Math.round((target.getTime() - today.getTime()) / 86_400_000);
}

export function getInitials(name = "U"): string {
  const parts = name.trim().split(/\s+/).filter(Boolean).slice(0, 2);
  return parts.map((w) => w[0]?.toUpperCase() ?? "").join("") || "U";
}

export function roleLabelId(role: string): string {
  switch (role) {
    case "admin":
      return "Administrator";
    case "petugas":
      return "Petugas Sarpras";
    case "peminjam":
      return "Siswa / Guru";
    default:
      return role;
  }
}
