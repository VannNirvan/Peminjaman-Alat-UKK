import { cookies } from "next/headers";

export interface FlashMessage {
  type: "success" | "error";
  text: string;
}

const FLASH_COOKIE = "ukk_flash_msg";

export async function setFlash(type: "success" | "error", text: string): Promise<void> {
  const store = await cookies();
  store.set(FLASH_COOKIE, JSON.stringify({ type, text }), {
    httpOnly: true,
    sameSite: "lax",
    path: "/",
    maxAge: 25,
  });
}

export async function getFlash(): Promise<FlashMessage | null> {
  const store = await cookies();
  const raw = store.get(FLASH_COOKIE)?.value;
  if (!raw) return null;
  try {
    const parsed = JSON.parse(raw) as FlashMessage;
    if ((parsed.type === "success" || parsed.type === "error") && typeof parsed.text === "string") {
      return parsed;
    }
    return null;
  } catch {
    return null;
  }
}
