import fs from "fs";
import path from "path";
import type { DB } from "./types";
import { seedDB } from "./seed";

const DB_PATH = path.join(process.cwd(), "data", "db.json");

export function loadDB(): DB {
  if (!fs.existsSync(DB_PATH)) {
    const db = seedDB();
    fs.mkdirSync(path.dirname(DB_PATH), { recursive: true });
    fs.writeFileSync(DB_PATH, JSON.stringify(db, null, 2));
    return db;
  }
  return JSON.parse(fs.readFileSync(DB_PATH, "utf-8")) as DB;
}

export function saveDB(db: DB) {
  fs.mkdirSync(path.dirname(DB_PATH), { recursive: true });
  fs.writeFileSync(DB_PATH, JSON.stringify(db, null, 2));
}

export function uid(prefix = ""): string {
  return (
    prefix +
    Math.random().toString(36).slice(2, 9) +
    Date.now().toString(36).slice(-4)
  );
}
