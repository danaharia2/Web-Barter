// Content-Based Filtering: TF-IDF + Cosine Similarity
import type { Item } from "./types";

const STOPWORDS = new Set([
  "yang", "dan", "di", "dengan", "untuk", "dari", "ini", "itu", "ada", "pada",
  "ke", "the", "of", "masih", "bisa", "barang", "bekas", "kondisi", "sangat",
  "sekali", "jarang", "pernah", "sudah", "akan", "juga", "serta", "buat",
]);

// Tokenisasi teks judul + kategori + deskripsi
export function tokenize(text: string): string[] {
  return text
    .toLowerCase()
    .split(/[^a-z0-9]+/)
    .filter((t) => t.length > 2 && !STOPWORDS.has(t));
}

function termFreq(tokens: string[]): Map<string, number> {
  const tf = new Map<string, number>();
  for (const t of tokens) tf.set(t, (tf.get(t) ?? 0) + 1);
  return tf;
}

// Inverse Document Frequency: idf(t) = ln(N / (1 + df(t))) + 1
export function buildIdf(docs: string[][]): Map<string, number> {
  const df = new Map<string, number>();
  for (const doc of docs) {
    for (const t of new Set(doc)) df.set(t, (df.get(t) ?? 0) + 1);
  }
  const idf = new Map<string, number>();
  const n = docs.length || 1;
  for (const [t, d] of df) idf.set(t, Math.log(n / (1 + d)) + 1);
  return idf;
}

// Vektor TF-IDF
export function vectorize(
  tokens: string[],
  idf: Map<string, number>
): Map<string, number> {
  const tf = termFreq(tokens);
  const vec = new Map<string, number>();
  for (const [t, f] of tf) {
    const v = (1 + Math.log(f)) * (idf.get(t) ?? 1);
    vec.set(t, v);
  }
  return vec;
}

// Cosine Similarity = dot(A,B) / (|A| * |B|)
export function cosine(a: Map<string, number>, b: Map<string, number>): number {
  let dot = 0;
  let na = 0;
  let nb = 0;
  for (const v of a.values()) na += v * v;
  for (const [t, v] of b) {
    const av = a.get(t);
    if (av) dot += av * v;
    nb += v * v;
  }
  if (na === 0 || nb === 0) return 0;
  return dot / (Math.sqrt(na) * Math.sqrt(nb));
}

// Dokumen teks suatu barang
export function docOf(item: Item): string {
  return `${item.title} ${item.category} ${item.description}`;
}

export interface ScoredItem {
  item: Item;
  score: number;
}

// Rekomendasi barang serupa berdasarkan satu barang (halaman detail)
export function recommendSimilar(
  target: Item,
  pool: Item[],
  k = 6
): ScoredItem[] {
  const docs = [docOf(target), ...pool.map(docOf)];
  const idf = buildIdf(docs);
  const vTarget = vectorize(tokenize(docOf(target)), idf);
  return pool
    .map((item, i) => ({
      item,
      score: cosine(vTarget, vectorize(tokenize(docs[i + 1]), idf)),
    }))
    .filter((s) => s.item.id !== target.id && s.score > 0)
    .sort((a, b) => b.score - a.score)
    .slice(0, k);
}

// Rekomendasi untuk pengguna: profil pengguna dibangun dari
// barang miliknya + barang di wishlist-nya, lalu dicocokkan
// dengan seluruh barang tersedia milik pengguna lain
export function recommendForUser(
  profileItems: Item[],
  pool: Item[],
  ownerId: string,
  k = 6
): ScoredItem[] {
  const candidates = pool.filter((i) => i.ownerId !== ownerId);
  if (profileItems.length === 0) return [];
  const profileDoc = profileItems.map(docOf).join(" ");
  const docs = [profileDoc, ...candidates.map(docOf)];
  const idf = buildIdf(docs);
  const vProfile = vectorize(tokenize(profileDoc), idf);
  return candidates
    .map((item, i) => ({
      item,
      score: cosine(vProfile, vectorize(tokenize(docs[i + 1]), idf)),
    }))
    .filter((s) => s.score > 0)
    .sort((a, b) => b.score - a.score)
    .slice(0, k);
}
