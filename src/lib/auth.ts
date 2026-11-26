import { SignJWT, jwtVerify } from "jose";
import { cookies } from "next/headers";
import { redirect } from "next/navigation";
import bcrypt from "bcryptjs";

export type UserRole = "admin" | "petugas" | "peminjam";

export interface SessionUser {
  id_user: number;
  nama_lengkap: string;
  username: string;
  role: UserRole;
}

export const SESSION_COOKIE_NAME = "ukk_sarpras_session";

function getSecretKey(): Uint8Array {
  const secret =
    process.env.SESSION_SECRET ||
    "ukk-smk-telekomunikasi-du-default-dev-secret-change-in-vercel";
  return new TextEncoder().encode(secret);
}

export async function hashPassword(plain: string): Promise<string> {
  return bcrypt.hash(plain, 10);
}

export async function verifyPassword(plain: string, hashed: string): Promise<boolean> {
  const normalized = hashed.startsWith("$2y$") ? "$2a$" + hashed.slice(4) : hashed;
  return bcrypt.compare(plain, normalized);
}

export async function createSessionToken(user: SessionUser, remember = false): Promise<string> {
  const exp = remember ? "30d" : "24h";
  return new SignJWT({
    id_user: user.id_user,
    nama_lengkap: user.nama_lengkap,
    username: user.username,
    role: user.role,
  })
    .setProtectedHeader({ alg: "HS256" })
    .setIssuedAt()
    .setExpirationTime(exp)
    .sign(getSecretKey());
}

export async function verifySessionToken(token: string): Promise<SessionUser | null> {
  try {
    const { payload } = await jwtVerify(token, getSecretKey());
    if (
      typeof payload.id_user !== "number" ||
      typeof payload.username !== "string" ||
      typeof payload.nama_lengkap !== "string" ||
      (payload.role !== "admin" && payload.role !== "petugas" && payload.role !== "peminjam")
    ) {
      return null;
    }
    return {
      id_user: payload.id_user,
      nama_lengkap: payload.nama_lengkap,
      username: payload.username,
      role: payload.role,
    };
  } catch {
    return null;
  }
}

export async function setSessionCookie(user: SessionUser, remember = false): Promise<void> {
  const token = await createSessionToken(user, remember);
  const store = await cookies();
  store.set(SESSION_COOKIE_NAME, token, {
    httpOnly: true,
    sameSite: "lax",
    secure: process.env.NODE_ENV === "production",
    path: "/",
    maxAge: remember ? 60 * 60 * 24 * 30 : 60 * 60 * 24,
  });
}

export async function clearSessionCookie(): Promise<void> {
  const store = await cookies();
  store.delete(SESSION_COOKIE_NAME);
}

export async function getSessionUser(): Promise<SessionUser | null> {
  const store = await cookies();
  const token = store.get(SESSION_COOKIE_NAME)?.value;
  if (!token) return null;
  return verifySessionToken(token);
}

export function dashboardPathForRole(role: string): string {
  switch (role.toLowerCase()) {
    case "admin":
      return "/admin/dashboard";
    case "petugas":
      return "/petugas/dashboard";
    default:
      return "/peminjam/dashboard";
  }
}

export async function requireRole(role: UserRole): Promise<SessionUser> {
  const user = await getSessionUser();
  if (!user) {
    redirect("/login");
  }
  if (user.role !== role) {
    redirect(dashboardPathForRole(user.role));
  }
  return user;
}
