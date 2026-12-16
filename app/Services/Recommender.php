<?php

namespace App\Services;

use App\Models\Item;

/**
 * Content-Based Filtering: TF-IDF (Term Frequency - Inverse Document Frequency)
 * + Cosine Similarity untuk merekomendasikan barang bekas yang mirip.
 *
 * - Tokenisasi dokumen teks barang (judul + kategori + deskripsi) dengan stopword bahasa Indonesia
 * - idf(t)  = ln(N / (1 + df(t))) + 1
 * - tf-idf  = (1 + ln tf(t,d)) × idf(t)
 * - cos(A,B) = A·B / (|A| |B|)
 */
class Recommender
{
    /** Stopword bahasa Indonesia (ditambah kata umum iklan barang bekas) */
    private const STOPWORDS = [
        'yang', 'dan', 'di', 'dengan', 'untuk', 'dari', 'ini', 'itu', 'ada', 'pada',
        'ke', 'the', 'of', 'masih', 'bisa', 'barang', 'bekas', 'kondisi', 'sangat',
        'sekali', 'jarang', 'pernah', 'sudah', 'akan', 'juga', 'serta', 'buat',
    ];

    /** Tokenisasi: huruf/angka saja, buang token <= 2 karakter dan stopword. */
    public static function tokenize(string $text): array
    {
        preg_match_all('/[a-z0-9]+/', strtolower($text), $m);

        return array_values(array_filter(
            $m[0],
            fn ($t) => strlen($t) > 2 && ! in_array($t, self::STOPWORDS, true)
        ));
    }

    /** Term frequency dokumen: token => jumlah kemunculan. */
    private static function termFreq(array $tokens): array
    {
        $tf = [];
        foreach ($tokens as $t) {
            $tf[$t] = ($tf[$t] ?? 0) + 1;
        }

        return $tf;
    }

    /** Inverse Document Frequency seluruh korpus dokumen token. */
    private static function buildIdf(array $docs): array
    {
        $df = [];
        foreach ($docs as $doc) {
            foreach (array_unique($doc) as $t) {
                $df[$t] = ($df[$t] ?? 0) + 1;
            }
        }
        $n = max(count($docs), 1);
        $idf = [];
        foreach ($df as $t => $d) {
            $idf[$t] = log($n / (1 + $d)) + 1;
        }

        return $idf;
    }

    /** Vektor TF-IDF suatu dokumen: term => bobot. */
    private static function vectorize(array $tokens, array $idf): array
    {
        $vec = [];
        foreach (self::termFreq($tokens) as $t => $f) {
            $vec[$t] = (1 + log($f)) * ($idf[$t] ?? 1);
        }

        return $vec;
    }

    /** Cosine Similarity dua vektor. */
    private static function cosine(array $a, array $b): float
    {
        $dot = 0.0;
        $na = 0.0;
        foreach ($a as $v) {
            $na += $v * $v;
        }
        $nb = 0.0;
        foreach ($b as $t => $v) {
            $nb += $v * $v;
            if (isset($a[$t])) {
                $dot += $a[$t] * $v;
            }
        }
        if ($na == 0 || $nb == 0) {
            return 0.0;
        }

        return $dot / (sqrt($na) * sqrt($nb));
    }

    /**
     * Rekomendasi barang serupa berdasarkan satu barang (halaman detail).
     * Mengembalikan array [['item' => Item, 'skor' => float], ...] diurut menurun.
     */
    public static function rekomendasiSerupa(Item $target, $pool, int $k = 6): array
    {
        $candidates = collect($pool)->reject(fn ($i) => $i->id === $target->id)->values();
        if ($candidates->isEmpty()) {
            return [];
        }

        $docs = [$target->dokumen(), ...$candidates->map(fn ($i) => $i->dokumen())];
        $tokens = array_map(fn ($d) => self::tokenize($d), $docs);
        $idf = self::buildIdf($tokens);
        $vTarget = self::vectorize($tokens[0], $idf);

        return $candidates
            ->map(fn ($item, $i) => [
                'item' => $item,
                'skor' => self::cosine($vTarget, self::vectorize($tokens[$i + 1], $idf)),
            ])
            ->filter(fn ($s) => $s['skor'] > 0)
            ->sortByDesc('skor')
            ->take($k)
            ->values()
            ->all();
    }

    /**
     * Rekomendasi personal untuk pengguna: profil pengguna dibangun dari
     * barang miliknya + barang di wishlist-nya, lalu dicocokkan dengan
     * seluruh barang tersedia milik pengguna lain.
     */
    public static function rekomendasiPengguna($profileItems, $pool, int $userId, int $k = 6): array
    {
        $profile = collect($profileItems);
        if ($profile->isEmpty()) {
            return [];
        }

        $profileDoc = $profile->map(fn ($i) => $i->dokumen())->implode(' ');
        $candidates = collect($pool)->reject(fn ($i) => $i->user_id === $userId)->values();
        if ($candidates->isEmpty()) {
            return [];
        }

        $docs = [$profileDoc, ...$candidates->map(fn ($i) => $i->dokumen())];
        $tokens = array_map(fn ($d) => self::tokenize($d), $docs);
        $idf = self::buildIdf($tokens);
        $vProfile = self::vectorize($tokens[0], $idf);

        return $candidates
            ->map(fn ($item, $i) => [
                'item' => $item,
                'skor' => self::cosine($vProfile, self::vectorize($tokens[$i + 1], $idf)),
            ])
            ->filter(fn ($s) => $s['skor'] > 0)
            ->sortByDesc('skor')
            ->take($k)
            ->values()
            ->all();
    }
}
