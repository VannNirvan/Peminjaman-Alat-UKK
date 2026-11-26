import { Pool, type PoolClient, type QueryResult, type QueryResultRow } from "pg";

declare global {
  var __ukkPgPool: Pool | undefined;
}

export function isDatabaseConfigured(): boolean {
  return Boolean(process.env.DATABASE_URL && process.env.DATABASE_URL.trim().length > 0);
}

export function getPool(): Pool {
  if (!isDatabaseConfigured()) {
    throw new Error(
      "Variabel DATABASE_URL belum diatur. Tambahkan koneksi PostgreSQL Supabase di .env.local atau Environment Variables Vercel."
    );
  }

  if (!globalThis.__ukkPgPool) {
    const useSsl = process.env.DATABASE_SSL !== "false";
    globalThis.__ukkPgPool = new Pool({
      connectionString: process.env.DATABASE_URL,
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
