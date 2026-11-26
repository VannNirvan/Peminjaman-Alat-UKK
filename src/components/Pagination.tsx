import Link from "next/link";

interface PaginationProps {
  basePath: string;
  currentPage: number;
  totalItems: number;
  perPage: number;
  queryParams?: Record<string, string | undefined>;
}

export function Pagination({
  basePath,
  currentPage,
  totalItems,
  perPage,
  queryParams = {},
}: PaginationProps) {
  const totalPages = Math.max(1, Math.ceil(totalItems / perPage));
  if (totalItems === 0) return null;

  const from = (currentPage - 1) * perPage + 1;
  const to = Math.min(currentPage * perPage, totalItems);

  const buildHref = (page: number) => {
    const sp = new URLSearchParams();
    Object.entries(queryParams).forEach(([k, v]) => {
      if (v !== undefined && v !== "") sp.set(k, v);
    });
    sp.set("page", String(page));
    return `${basePath}?${sp.toString()}`;
  };

  const pages: number[] = [];
  for (let i = 1; i <= totalPages; i++) {
    pages.push(i);
  }

  return (
    <nav className="saas-pagination" aria-label="Navigasi halaman">
      <div style={{ fontSize: "0.86rem", fontWeight: 600, color: "#334155" }}>
        Menampilkan <strong className="font-mono">{from}</strong> sampai{" "}
        <strong className="font-mono">{to}</strong> dari{" "}
        <strong className="font-mono">{totalItems}</strong> data
      </div>
      {totalPages > 1 && (
        <ul className="saas-page-list">
          <li>
            <Link
              href={buildHref(Math.max(1, currentPage - 1))}
              className={`saas-page-link ${currentPage <= 1 ? "is-disabled" : ""}`}
              aria-disabled={currentPage <= 1}
            >
              Sebelumnya
            </Link>
          </li>
          {pages.map((p) => (
            <li key={p}>
              <Link
                href={buildHref(p)}
                className={`saas-page-link ${p === currentPage ? "is-active" : ""}`}
                aria-current={p === currentPage ? "page" : undefined}
              >
                {p}
              </Link>
            </li>
          ))}
          <li>
            <Link
              href={buildHref(Math.min(totalPages, currentPage + 1))}
              className={`saas-page-link ${currentPage >= totalPages ? "is-disabled" : ""}`}
              aria-disabled={currentPage >= totalPages}
            >
              Berikutnya
            </Link>
          </li>
        </ul>
      )}
    </nav>
  );
}
