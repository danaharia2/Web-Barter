import { cookies } from "next/headers";
import { loadDB } from "./store";
import type { User } from "./types";

export const SESSION_COOKIE = "bb_user";

export async function getSessionUser(): Promise<User | null> {
  const store = await cookies();
  const id = store.get(SESSION_COOKIE)?.value;
  if (!id) return null;
  const db = loadDB();
  return db.users.find((u) => u.id === id) ?? null;
}
