<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class GeoAddressService
{
    private const NOMINATIM_REVERSE = 'https://nominatim.openstreetmap.org/reverse';
    private const NOMINATIM_SEARCH = 'https://nominatim.openstreetmap.org/search';
    private const USER_AGENT = 'RentSpacePurwokerto/1.0 (https://rentspacepurwokerto.my.id)';

    private const BANYUMAS_KELURAHAN_TO_KECAMATAN = [
        // Purwokerto Utara
        'bancarkembar' => 'Purwokerto Utara', 'bobosan' => 'Purwokerto Utara', 'grendeng' => 'Purwokerto Utara',
        'karangwangkal' => 'Purwokerto Utara', 'pabuaran' => 'Purwokerto Utara', 'purwanegara' => 'Purwokerto Utara',
        'sumampir' => 'Purwokerto Utara',
        // Purwokerto Timur
        'arcawinangun' => 'Purwokerto Timur', 'kranji' => 'Purwokerto Timur', 'mersi' => 'Purwokerto Timur',
        'purwokerto lor' => 'Purwokerto Timur', 'purwokerto wetan' => 'Purwokerto Timur', 'sokanegara' => 'Purwokerto Timur',
        // Purwokerto Selatan
        'berkoh' => 'Purwokerto Selatan', 'karangklesem' => 'Purwokerto Selatan', 'karangpucung' => 'Purwokerto Selatan',
        'purwokerto kidul' => 'Purwokerto Selatan', 'purwokerto kulon' => 'Purwokerto Selatan', 'tanjung' => 'Purwokerto Selatan',
        'teluk' => 'Purwokerto Selatan',
        // Purwokerto Barat
        'bantarsoka' => 'Purwokerto Barat', 'karanglewas lor' => 'Purwokerto Barat', 'kedungwuluh' => 'Purwokerto Barat',
        'kober' => 'Purwokerto Barat', 'pasir kidul' => 'Purwokerto Barat', 'pasirmuncang' => 'Purwokerto Barat',
        'rejasari' => 'Purwokerto Barat',
        // Kembaran
        'bantarwuni' => 'Kembaran', 'bojongsari' => 'Kembaran', 'dukuhwaluh' => 'Kembaran', 'karangsari' => 'Kembaran',
        'karangsoka' => 'Kembaran', 'karangtengah' => 'Kembaran', 'kembaran' => 'Kembaran', 'kramat' => 'Kembaran',
        'larangan' => 'Kembaran', 'ledug' => 'Kembaran', 'linggasari' => 'Kembaran', 'pliken' => 'Kembaran',
        'purbadana' => 'Kembaran', 'purwodadi' => 'Kembaran', 'sambeng kulon' => 'Kembaran', 'sambeng wetan' => 'Kembaran',
        'tambaksari kidul' => 'Kembaran',
        // Sokaraja
        'banjaranyar' => 'Sokaraja', 'banjarsari kidul' => 'Sokaraja', 'jompo kulon' => 'Sokaraja', 'kalikidang' => 'Sokaraja',
        'karangduren' => 'Sokaraja', 'karangkedawung' => 'Sokaraja', 'karangnanas' => 'Sokaraja', 'karangrau' => 'Sokaraja',
        'kedondong' => 'Sokaraja', 'klahang' => 'Sokaraja', 'lemberang' => 'Sokaraja', 'sokaraja kidul' => 'Sokaraja',
        'sokaraja kulon' => 'Sokaraja', 'sokaraja lor' => 'Sokaraja', 'sokaraja tengah' => 'Sokaraja', 'sokaraja wetan' => 'Sokaraja',
        'wiradadi' => 'Sokaraja',
        // Baturraden
        'karangmangu' => 'Baturraden', 'karangsalam lor' => 'Baturraden', 'kebumen' => 'Baturraden',
        'kemutug kidul' => 'Baturraden', 'kemutug lor' => 'Baturraden', 'ketenger' => 'Baturraden', 'kutasari' => 'Baturraden',
        'pamijen' => 'Baturraden', 'pandak' => 'Baturraden', 'purwosari' => 'Baturraden', 'rempoah' => 'Baturraden',
        // Sumbang
        'banjarsari kulon' => 'Sumbang', 'banjarsari wetan' => 'Sumbang', 'banteran' => 'Sumbang', 'ciberem' => 'Sumbang',
        'datar' => 'Sumbang', 'gandatapa' => 'Sumbang', 'karangcegak' => 'Sumbang', 'karanggintung' => 'Sumbang',
        'karangturi' => 'Sumbang', 'kawungcarang' => 'Sumbang', 'kebanggan' => 'Sumbang', 'kedungmalang' => 'Sumbang',
        'kotayasa' => 'Sumbang', 'limpakuwus' => 'Sumbang', 'sikapat' => 'Sumbang', 'silado' => 'Sumbang',
        'sumbang' => 'Sumbang', 'susukan' => 'Sumbang', 'tambaksogra' => 'Sumbang',
        // Patikraja & Kedungbanteng & Karanglewas
        'patikraja' => 'Patikraja', 'notog' => 'Patikraja', 'karangendep' => 'Patikraja', 'sokawera' => 'Patikraja',
        'kedungbanteng' => 'Kedungbanteng', 'beji' => 'Kedungbanteng', 'karangsalam kidul' => 'Kedungbanteng', 'keniten' => 'Kedungbanteng',
        'karanglewas' => 'Karanglewas', 'pasir kulon' => 'Karanglewas', 'pasir lor' => 'Karanglewas', 'pasir wetan' => 'Karanglewas',
        'tamansari' => 'Karanglewas', 'pangebatan' => 'Karanglewas', 'kalibagor' => 'Kalibagor', 'pajerukan' => 'Kalibagor',
    ];

    /**
     * Reverse geocode lat/lng to structured Indonesian administrative fields.
     */
    public function reverse(float $lat, float $lng): array
    {
        $key = 'geo_rev_' . number_format($lat, 5, '.', '') . '_' . number_format($lng, 5, '.', '');

        return Cache::remember($key, now()->addDays(7), function () use ($lat, $lng) {
            try {
                $resp = Http::timeout(8)
                    ->withHeaders([
                        'User-Agent' => self::USER_AGENT,
                        'Accept-Language' => 'id,en;q=0.5',
                    ])
                    ->get(self::NOMINATIM_REVERSE, [
                        'format' => 'jsonv2',
                        'lat' => $lat,
                        'lon' => $lng,
                        'addressdetails' => 1,
                        'zoom' => 18,
                    ]);

                if (!$resp->successful()) {
                    return $this->emptyResult($lat, $lng, 'Gagal mengambil data alamat.');
                }

                $data = $resp->json();
                $addr = is_array($data['address'] ?? null) ? $data['address'] : [];

                return $this->parseIndonesianAddress($lat, $lng, $addr, (string) ($data['display_name'] ?? ''));
            } catch (\Throwable $e) {
                return $this->emptyResult($lat, $lng, 'Layanan peta sedang sibuk, silakan isi alamat secara manual.');
            }
        });
    }

    /**
     * Search places in Indonesia for quick map jump.
     */
    public function search(string $query): array
    {
        $q = trim($query);
        if (mb_strlen($q) < 3) {
            return [];
        }

        $key = 'geo_search_' . md5(mb_strtolower($q));

        return Cache::remember($key, now()->addHours(12), function () use ($q) {
            try {
                $resp = Http::timeout(8)
                    ->withHeaders([
                        'User-Agent' => self::USER_AGENT,
                        'Accept-Language' => 'id,en;q=0.5',
                    ])
                    ->get(self::NOMINATIM_SEARCH, [
                        'format' => 'jsonv2',
                        'q' => $q,
                        'countrycodes' => 'id',
                        'limit' => 5,
                        'addressdetails' => 1,
                    ]);

                if (!$resp->successful()) {
                    return [];
                }

                return collect($resp->json() ?? [])->map(fn ($item) => [
                    'display_name' => (string) ($item['display_name'] ?? ''),
                    'lat' => (float) ($item['lat'] ?? 0),
                    'lng' => (float) ($item['lon'] ?? 0),
                ])->filter(fn ($i) => $i['lat'] !== 0.0 && $i['lng'] !== 0.0)->values()->all();
            } catch (\Throwable $e) {
                return [];
            }
        });
    }

    /**
     * Parse OpenStreetMap Nominatim address parts into Indonesian hierarchy:
     * Provinsi -> Kabupaten/Kota -> Kecamatan -> Kelurahan/Desa -> Detail Jalan/No.
     */
    public function parseIndonesianAddress(float $lat, float $lng, array $addr, string $displayName = ''): array
    {
        $provinsi = trim((string) ($addr['state'] ?? $addr['region'] ?? ''));

        // Kabupaten / Kota
        $kabupaten = trim((string) (
            $addr['county']
            ?? $addr['city']
            ?? $addr['regency']
            ?? $addr['municipality']
            ?? $addr['state_district']
            ?? ''
        ));

        // Kelurahan / Desa (usually village / hamlet / quarter / neighbourhood)
        $kelurahan = trim((string) (
            $addr['village']
            ?? $addr['suburb']
            ?? $addr['neighbourhood']
            ?? $addr['hamlet']
            ?? $addr['quarter']
            ?? ''
        ));

        // Kecamatan (often city_district / district / town / municipality when county is set)
        $kecamatan = trim((string) (
            $addr['city_district']
            ?? $addr['district']
            ?? $addr['town']
            ?? ''
        ));

        // Special Indonesian OSM quirk: sometimes municipality/city holds Kecamatan when county holds Kabupaten
        if ($kecamatan === '' && !empty($addr['county'])) {
            $candidate = trim((string) ($addr['municipality'] ?? $addr['city'] ?? $addr['suburb'] ?? ''));
            if ($candidate !== '' && strcasecmp($candidate, $kabupaten) !== 0 && strcasecmp($candidate, $kelurahan) !== 0) {
                $kecamatan = $candidate;
            }
        }

        // Fallback if suburb was used for kelurahan but village also exists
        if (!empty($addr['village']) && !empty($addr['suburb']) && strcasecmp($addr['village'], $addr['suburb']) !== 0) {
            $kelurahan = trim((string) $addr['village']);
            if ($kecamatan === '') {
                $kecamatan = trim((string) $addr['suburb']);
            }
        }

        // Detail jalan + nomor rumah / nama gedung / perumahan
        $detailParts = array_filter([
            trim((string) ($addr['road'] ?? $addr['pedestrian'] ?? $addr['footway'] ?? '')),
            !empty($addr['house_number']) ? ('No. ' . trim((string) $addr['house_number'])) : '',
            trim((string) ($addr['residential'] ?? $addr['amenity'] ?? $addr['building'] ?? '')),
        ], fn ($v) => $v !== '');
        $detailAlamat = implode(', ', array_values(array_unique($detailParts)));

        // Authoritative Banyumas kelurahan -> kecamatan override (fixes OSM missing kecamatan in Banyumas)
        if ($kelurahan !== '' && preg_match('/banyumas|purwokerto/i', $kabupaten)) {
            $lookup = self::BANYUMAS_KELURAHAN_TO_KECAMATAN[mb_strtolower($kelurahan)] ?? null;
            if ($lookup !== null) {
                $kecamatan = $lookup;
            }
        }

        // Compose clean full address: Provinsi, Kabupaten, Kecamatan, Kelurahan, Detail
        $fullParts = array_filter([
            $provinsi,
            $kabupaten,
            $kecamatan,
            $kelurahan,
            $detailAlamat,
        ], fn ($v) => $v !== '');

        return [
            'ok' => true,
            'latitude' => round($lat, 7),
            'longitude' => round($lng, 7),
            'provinsi' => $provinsi,
            'kabupaten' => $kabupaten,
            'kecamatan' => $kecamatan,
            'kelurahan' => $kelurahan,
            'detail_alamat' => $detailAlamat,
            'full_address' => !empty($fullParts) ? implode(', ', $fullParts) : $displayName,
            'display_name' => $displayName,
        ];
    }

    /**
     * Auto-parse any free-text Indonesian address (e.g. "jalan wijaya kusuma 2 ledug no 35")
     * into structured Provinsi, Kabupaten, Kecamatan, Kelurahan, and cleaned street/number detail.
     */
    public function parseFreeText(string $rawInput): array
    {
        $raw = trim(preg_replace('/\s+/', ' ', $rawInput));
        if (mb_strlen($raw) < 4) {
            return $this->emptyResult(0, 0, 'Alamat terlalu singkat.');
        }

        $cacheKey = 'geo_parse_v2_' . md5(mb_strtolower($raw));

        return Cache::remember($cacheKey, now()->addDays(7), function () use ($raw) {
            // Strip house number / RT / RW for cleaner OSM lookup, while preserving original for detail_alamat
            $withoutNo = trim(preg_replace('/\b(no\.?|nomor|rt\.?\s*\d+|rw\.?\s*\d+|blok\s+[a-z0-9\-]+)\s*[a-z0-9\-\/]*\b/iu', ' ', $raw));
            $withoutNo = trim(preg_replace('/\s+/', ' ', $withoutNo));

            // Normalize "jl" / "jln" -> "jalan" for better OSM match
            $normalized = preg_replace('/\b(jl\.?|jln\.?)\b/iu', 'Jalan', $withoutNo);
            $normalized = trim(preg_replace('/\s+/', ' ', $normalized));

            $defaultCity = \App\Services\SeoService::cityName();
            $hasRegionHint = (bool) preg_match('/\b(banyumas|purwokerto|jawa|jakarta|bandung|semarang|jogja|yogyakarta|surabaya|cilacap|purbalingga|banjarnegara|kebumen|tegal|brebes|solo|surakarta)\b/iu', $normalized);

            // Build candidate queries from most specific to broader fallback
            $candidates = [];
            if ($normalized !== '') {
                $candidates[] = $hasRegionHint ? $normalized : "{$normalized}, Banyumas";
                if (!$hasRegionHint) {
                    $candidates[] = "{$normalized}, {$defaultCity}";
                    $candidates[] = $normalized;
                }
            }

            // Fallback: last 2-3 words (often village/kecamatan like "ledug") + Banyumas
            $tokens = array_values(array_filter(preg_split('/[\s,]+/', $normalized), fn ($t) => mb_strlen($t) >= 3 && !preg_match('/^(jalan|gang|gg|perum|perumahan|desa|kelurahan|kecamatan)$/iu', $t)));
            if (count($tokens) >= 2) {
                $tail2 = implode(' ', array_slice($tokens, -2));
                $candidates[] = "{$tail2}, Banyumas";
                $tail1 = end($tokens);
                $candidates[] = "{$tail1}, Banyumas";
            } elseif (count($tokens) === 1) {
                $candidates[] = "{$tokens[0]}, Banyumas";
            }

            $hit = null;
            foreach (array_unique($candidates) as $query) {
                $hit = $this->nominatimFirstMatch($query);
                if ($hit) {
                    break;
                }
            }

            if (!$hit) {
                return [
                    'ok' => false,
                    'error' => 'Wilayah belum terdeteksi otomatis. Anda tetap bisa lanjut atau pilih titik di peta.',
                    'latitude' => null,
                    'longitude' => null,
                    'provinsi' => '',
                    'kabupaten' => '',
                    'kecamatan' => '',
                    'kelurahan' => '',
                    'detail_alamat' => $this->prettifyDetail($raw),
                    'full_address' => $this->prettifyDetail($raw),
                ];
            }

            $lat = (float) $hit['lat'];
            $lng = (float) $hit['lon'];
            $addr = is_array($hit['address'] ?? null) ? $hit['address'] : [];

            // Enrich via reverse() if kecamatan/kelurahan incomplete on search hit
            $parsed = $this->parseIndonesianAddress($lat, $lng, $addr, (string) ($hit['display_name'] ?? ''));
            if ($parsed['kecamatan'] === '' || $parsed['kelurahan'] === '') {
                $rev = $this->reverse($lat, $lng);
                if (!empty($rev['ok'])) {
                    foreach (['provinsi', 'kabupaten', 'kecamatan', 'kelurahan'] as $k) {
                        if ($parsed[$k] === '' && !empty($rev[$k])) {
                            $parsed[$k] = $rev[$k];
                        }
                    }
                }
            }

            // Clean user's street + house number so region names aren't duplicated
            $detailClean = $this->cleanDetailFromRaw($raw, [
                $parsed['provinsi'],
                $parsed['kabupaten'],
                $parsed['kecamatan'],
                $parsed['kelurahan'],
            ]);
            if ($detailClean === '') {
                $detailClean = $parsed['detail_alamat'] ?: $this->prettifyDetail($raw);
            }

            $parsed['detail_alamat'] = $detailClean;
            $fullParts = array_filter([
                $parsed['provinsi'],
                $parsed['kabupaten'],
                $parsed['kecamatan'],
                $parsed['kelurahan'],
                $detailClean,
            ], fn ($v) => $v !== '');
            $parsed['full_address'] = implode(', ', $fullParts);

            return $parsed;
        });
    }

    private function nominatimFirstMatch(string $query): ?array
    {
        try {
            $resp = Http::timeout(7)
                ->withHeaders([
                    'User-Agent' => self::USER_AGENT,
                    'Accept-Language' => 'id,en;q=0.5',
                ])
                ->get(self::NOMINATIM_SEARCH, [
                    'format' => 'jsonv2',
                    'q' => $query,
                    'countrycodes' => 'id',
                    'limit' => 1,
                    'addressdetails' => 1,
                ]);

            if (!$resp->successful()) {
                return null;
            }

            $items = $resp->json();
            return (is_array($items) && !empty($items[0]['lat'])) ? $items[0] : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function cleanDetailFromRaw(string $raw, array $regionNames): string
    {
        $clean = $raw;
        foreach ($regionNames as $name) {
            $n = trim((string) $name);
            if (mb_strlen($n) < 3) continue;
            $escaped = preg_quote($n, '/');
            $clean = preg_replace('/\b(?:kel\.?|kelurahan|desa|kec\.?|kecamatan|kab\.?|kabupaten|kota|prov\.?|provinsi)?\s*' . $escaped . '\b/iu', ' ', $clean);
        }
        $clean = trim(preg_replace('/\s*,\s*/', ', ', $clean), " ,");
        $clean = trim(preg_replace('/\s+/', ' ', $clean));

        return $this->prettifyDetail($clean);
    }

    private function prettifyDetail(string $text): string
    {
        $t = trim($text);
        if ($t === '') return '';

        // Title-case words while formatting Jl. / No. / RT / RW nicely
        $t = mb_convert_case($t, MB_CASE_TITLE, 'UTF-8');
        $t = preg_replace('/\b(Jalan|Jln\.?|Jl\.?)\b/iu', 'Jl.', $t);
        $t = preg_replace('/\b(No\.?|Nomor)\s*/iu', 'No. ', $t);
        $t = preg_replace('/\bRt\.?\b/iu', 'RT', $t);
        $t = preg_replace('/\bRw\.?\b/iu', 'RW', $t);
        $t = trim(preg_replace('/\s+/', ' ', $t));

        return $t;
    }

    private function emptyResult(float $lat, float $lng, string $error): array
    {
        return [
            'ok' => false,
            'error' => $error,
            'latitude' => round($lat, 7),
            'longitude' => round($lng, 7),
            'provinsi' => '',
            'kabupaten' => '',
            'kecamatan' => '',
            'kelurahan' => '',
            'detail_alamat' => '',
            'full_address' => '',
        ];
    }
}
