import { NextResponse } from "next/server";
import { isDatabaseConfigured, query } from "@/lib/db";

export const dynamic = "force-dynamic";

export async function GET() {
  if (!isDatabaseConfigured()) {
    return NextResponse.json(
      {
        ok: false,
        database: "not_configured",
        message: "DATABASE_URL / POSTGRES_URL belum diatur di Environment Variables Vercel",
      },
      { status: 503 }
    );
  }
  try {
    await query("SELECT 1");
    return NextResponse.json({ ok: true, database: "connected" });
  } catch (err) {
    return NextResponse.json(
      {
        ok: false,
        database: "error",
        message: err instanceof Error ? err.message : "Database error",
      },
      { status: 500 }
    );
  }
}
