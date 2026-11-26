import { NextResponse, type NextRequest } from "next/server";

const SESSION_COOKIE_NAME = "ukk_sarpras_session";

function getSecretString(): string {
  return (
    process.env.SESSION_SECRET ||
    "ukk-smk-telekomunikasi-du-default-dev-secret-change-in-vercel"
  );
}

function base64UrlToUint8Array(input: string): Uint8Array {
  const padded = input.replace(/-/g, "+").replace(/_/g, "/") + "===".slice((input.length + 3) % 4);
  const binary = atob(padded);
  const bytes = new Uint8Array(binary.length);
  for (let i = 0; i < binary.length; i += 1) {
    bytes[i] = binary.charCodeAt(i);
  }
  return bytes;
}

async function verifyEdgeSessionJwt(token: string): Promise<{ role?: string } | null> {
  const parts = token.split(".");
  if (parts.length !== 3) return null;

  const [headerB64, payloadB64, sigB64] = parts;
  const encoder = new TextEncoder();

  try {
    const header = JSON.parse(new TextDecoder().decode(base64UrlToUint8Array(headerB64))) as {
      alg?: string;
    };
    if (header.alg !== "HS256") return null;

    const key = await crypto.subtle.importKey(
      "raw",
      encoder.encode(getSecretString()),
      { name: "HMAC", hash: "SHA-256" },
      false,
      ["verify"]
    );

    const data = encoder.encode(`${headerB64}.${payloadB64}`);
    const signature = base64UrlToUint8Array(sigB64);
    const valid = await crypto.subtle.verify(
      "HMAC",
      key,
      signature.buffer as ArrayBuffer,
      data.buffer as ArrayBuffer
    );
    if (!valid) return null;

    const payload = JSON.parse(new TextDecoder().decode(base64UrlToUint8Array(payloadB64))) as {
      exp?: number;
      role?: string;
    };
    if (typeof payload.exp === "number" && Date.now() >= payload.exp * 1000) {
      return null;
    }

    return payload;
  } catch {
    return null;
  }
}

function dashboardFor(role: string): string {
  if (role === "admin") return "/admin/dashboard";
  if (role === "petugas") return "/petugas/dashboard";
  return "/peminjam/dashboard";
}

export async function middleware(request: NextRequest) {
  const { pathname } = request.nextUrl;

  const isAdminRoute = pathname.startsWith("/admin");
  const isPetugasRoute = pathname.startsWith("/petugas");
  const isPeminjamRoute = pathname.startsWith("/peminjam");

  if (!isAdminRoute && !isPetugasRoute && !isPeminjamRoute) {
    return NextResponse.next();
  }

  const token = request.cookies.get(SESSION_COOKIE_NAME)?.value;
  if (!token) {
    return NextResponse.redirect(new URL("/login", request.url));
  }

  const payload = await verifyEdgeSessionJwt(token);
  if (!payload || typeof payload.role !== "string") {
    const res = NextResponse.redirect(new URL("/login", request.url));
    res.cookies.delete(SESSION_COOKIE_NAME);
    return res;
  }

  const role = payload.role;
  if (isAdminRoute && role !== "admin") {
    return NextResponse.redirect(new URL(dashboardFor(role), request.url));
  }
  if (isPetugasRoute && role !== "petugas") {
    return NextResponse.redirect(new URL(dashboardFor(role), request.url));
  }
  if (isPeminjamRoute && role !== "peminjam") {
    return NextResponse.redirect(new URL(dashboardFor(role), request.url));
  }

  return NextResponse.next();
}

export const config = {
  matcher: ["/admin/:path*", "/petugas/:path*", "/peminjam/:path*"],
};
