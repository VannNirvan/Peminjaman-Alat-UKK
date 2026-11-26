import { Pool, type PoolClient, type QueryResult, type QueryResultRow } from "pg";

declare global {
  var __ukkPgPool: Pool | undefined;
}

export function getDatabaseUrl(): string {
  const raw =
    process.env.DATABASE_URL ||
    process.env.POSTGRES_URL ||
    process.env.POSTGRES_PRISMA_URL ||
    process.env.POSTGRES_URL_NON_POOLING ||
    process.env.SUPABASE_DB_URL ||
    "";
  return raw.trim().replace(/^["']|["']$/g, "");
}

function normalizeConnectionString(rawUrl: string, useSsl: boolean): string {
  if (!useSsl) return rawUrl;
  try {
    const parsed = new URL(rawUrl);
    parsed.searchParams.delete("sslmode");
    parsed.searchParams.delete("sslrootcert");
    parsed.searchParams.delete("sslcert");
    parsed.searchParams.delete("sslkey");
    return parsed.toString();
  } catch {
    return rawUrl;
  }
}

export function isDatabaseConfigured(): boolean {
  return getDatabaseUrl().length > 0;
}

export function getPool(): Pool {
  const rawUrl = getDatabaseUrl();
  if (!rawUrl) {
    throw new Error(
      "Variabel DATABASE_URL / POSTGRES_URL belum diatur. Tambahkan koneksi PostgreSQL Supabase di .env.local atau Environment Variables Vercel."
    );
  }

  if (!globalThis.__ukkPgPool) {
    const useSsl = process.env.DATABASE_SSL !== "false";
    globalThis.__ukkPgPool = new Pool({
      connectionString: normalizeConnectionString(rawUrl, useSsl),
      ssl: useSsl ? { rejectUnauthorized: false } : false,
      max: 5,
      idleTimeoutMillis: 20_000,
      connectionTimeoutMillis: 10_000,
    });
  }

  return globalThis.__ukkPgPool;
}

export async function query<T extends QueryResultRow = QueryResultRow>(
  text: string,
  params?: unknown[]
): Promise<QueryResult<T>> {
  const pool = getPool();
  return pool.query<T>(text, params);
}

export async function withTransaction<T>(fn: (client: PoolClient) => Promise<T>): Promise<T> {
  const client = await getPool().connect();
  try {
    await client.query("BEGIN");
    const result = await fn(client);
    await client.query("COMMIT");
    return result;
  } catch (err) {
    await client.query("ROLLBACK");
    throw err;
  } finally {
    client.release();
  }
}

export async function logActivity(
  aksi: string,
  deskripsi: string,
  idUser?: number | null,
  client?: PoolClient
): Promise<void> {
  try {
    const sql =
      "INSERT INTO log_aktivitas (id_user, aksi, deskripsi, waktu) VALUES ($1, $2, $3, NOW())";
    if (client) {
      await client.query(sql, [idUser ?? null, aksi, deskripsi]);
    } else {
      await query(sql, [idUser ?? null, aksi, deskripsi]);
    }
  } catch {
    // Jangan gagalkan transaksi utama hanya karena log gagal ditulis
  }
}
