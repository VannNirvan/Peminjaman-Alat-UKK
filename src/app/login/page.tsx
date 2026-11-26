import { redirect } from "next/navigation";
import { dashboardPathForRole, getSessionUser } from "@/lib/auth";
import { getFlash } from "@/lib/flash";
import { LoginClient } from "@/components/LoginClient";

export const dynamic = "force-dynamic";

export default async function LoginPage({
  searchParams,
}: {
  searchParams: Promise<{ role?: string; switch?: string }>;
}) {
  const params = await searchParams;
  const user = await getSessionUser();

  if (user && !params.role && !params.switch) {
    redirect(dashboardPathForRole(user.role));
  }

  const flash = await getFlash();
  const initialRole = (params.role ?? "").toLowerCase();

  return <LoginClient initialRole={initialRole} flash={flash} />;
}
