<?php

namespace App\Services\CuanJujur;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class HybridAnalyzer
{
    /**
     * Gabungkan data internal toko (menu, bahan, referensi Kaggle) dengan
     * riset pasar internet (Gemini Google Search Grounding) untuk analisis & perbandingan.
     */
    public function analyze(string $topic, array $items = [], ?string $question = null): array
    {
        $cleanTopic = trim($topic);
        $cleanItems = array_values(array_filter(array_map(
            fn ($v) => trim((string) $v),
            $items
        )));

        $storeData = $this->gatherStoreData($cleanTopic, $cleanItems);
        $internetData = $this->searchInternetMarket($cleanTopic, $cleanItems, $question);

        return [
            'topic' => $cleanTopic,
            'items' => $cleanItems,
            'store_data' => $storeData,
            'internet_data' => $internetData,
            'note' => 'Pisahkan dengan jelas mana angka dari data toko sendiri dan mana estimasi/riset pasar internet.',
        ];
    }

    private function gatherStoreData(string $topic, array $items): array
    {
        $keywords = $this->extractKeywords($topic.' '.implode(' ', $items));

        $menus = DB::table('cj_menus')->get(['id', 'name', 'price', 'packaging', 'target_margin']);
        $matchedMenus = $menus->filter(function ($m) use ($keywords) {
            if (! $keywords) {
                return true;
            }
            $name = mb_strtolower((string) $m->name);
            foreach ($keywords as $kw) {
                if (str_contains($name, $kw)) {
                    return true;
                }
            }

            return false;
        })->take(10)->map(fn ($m) => [
            'name' => $m->name,
            'price' => (int) $m->price,
            'packaging' => (int) $m->packaging,
        ])->values()->all();

        $ingredients = DB::table('cj_ingredients')->get(['id', 'name', 'brand', 'unit', 'unit_price']);
        $matchedIngredients = $ingredients->filter(function ($i) use ($keywords) {
            if (! $keywords) {
                return true;
            }
            $name = mb_strtolower((string) $i->name);
            foreach ($keywords as $kw) {
                if (str_contains($name, $kw)) {
                    return true;
                }
            }

            return false;
        })->take(15)->map(fn ($i) => [
            'name' => $i->name,
            'brand' => $i->brand,
            'unit' => $i->unit,
            'unit_price' => (float) $i->unit_price,
        ])->values()->all();

        $kaggleMatches = [];
        if ($keywords) {
            $q = DB::table('cj_recipe_references');
            $q->where(function ($sub) use ($keywords) {
                foreach (array_slice($keywords, 0, 3) as $kw) {
                    $sub->orWhereRaw('LOWER(title) LIKE ?', ['%'.$kw.'%']);
                }
            });
            $kaggleMatches = $q->orderByDesc('loves')->limit(5)->pluck('title')->all();
        }

        return [
            'matched_menus' => $matchedMenus,
            'matched_ingredients' => $matchedIngredients,
            'kaggle_recipe_matches' => $kaggleMatches,
            'has_store_menus' => ! empty($matchedMenus),
        ];
    }

    private function searchInternetMarket(string $topic, array $items, ?string $question): array
    {
        $apiKey = (string) config('cuanjujur.key');
        if ($apiKey === '') {
            return ['available' => false, 'summary' => 'GEMINI_API_KEY belum tersedia untuk riset internet.', 'sources' => []];
        }

        $itemsText = $items ? ('Item yang dibandingkan: '.implode(', ', $items).'.') : '';
        $prompt = trim(
            "Lakukan riset pasar kuliner UMKM Indonesia terbaru untuk topik: {$topic}. {$itemsText} "
            .($question ? "Pertanyaan spesifik: {$question}. " : '')
            .'Berikan kisaran harga jual pasaran di Indonesia (dalam Rupiah per porsi), perbandingan mana yang biasanya paling tinggi sampai paling terjangkau beserta alasannya (mis. biaya bahan keju/saus/impor, positioning pasar). Jawab padat dan faktual dalam bahasa Indonesia.'
        );

        $models = array_values(array_unique(array_filter([
            config('cuanjujur.model'),
            'gemini-3.5-flash-lite',
            'gemini-flash-lite-latest',
        ])));

        foreach ($models as $model) {
            try {
                $res = Http::timeout(20)
                    ->withHeaders(['x-goog-api-key' => $apiKey])
                    ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                        'contents' => [['role' => 'user', 'parts' => [['text' => $prompt]]]],
                        'tools' => [['google_search' => new \stdClass]],
                    ]);

                if (! $res->ok()) {
                    continue;
                }

                $data = $res->json();
                $parts = $data['candidates'][0]['content']['parts'] ?? [];
                $text = trim(collect($parts)->pluck('text')->filter()->implode("\n"));

                $chunks = $data['candidates'][0]['groundingMetadata']['groundingChunks'] ?? [];
                $sources = collect($chunks)
                    ->map(fn ($c) => [
                        'title' => (string) ($c['web']['title'] ?? ''),
                        'uri' => (string) ($c['web']['uri'] ?? ''),
                    ])
                    ->filter(fn ($s) => $s['uri'] !== '')
                    ->unique('uri')
                    ->take(4)
                    ->values()
                    ->all();

                if ($text !== '') {
                    return [
                        'available' => true,
                        'grounded' => ! empty($sources),
                        'summary' => $text,
                        'sources' => $sources,
                    ];
                }
            } catch (\Throwable) {
                continue;
            }
        }

        return [
            'available' => false,
            'grounded' => false,
            'summary' => 'Pencarian internet langsung sedang tidak tersedia; gunakan estimasi kuliner UMKM Indonesia yang realistis dan beri label "estimasi pasar".',
            'sources' => [],
        ];
    }

    private function extractKeywords(string $text): array
    {
        $stop = [
            'bandingkan', 'perbandingan', 'analisis', 'harga', 'jual', 'jualnya', 'mana', 'yang', 'lebih',
            'tinggi', 'rendah', 'murah', 'mahal', 'ketiga', 'tersebut', 'menu', 'resep', 'dari', 'dan',
            'untuk', 'dengan', 'coba', 'tolong', 'pasaran', 'pasar', 'internet', 'data',
        ];

        return array_values(array_unique(array_filter(
            preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($text)) ?: [],
            fn ($w) => mb_strlen($w) >= 3 && ! in_array($w, $stop, true)
        )));
    }
}
