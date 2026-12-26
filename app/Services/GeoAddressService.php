<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class GeoAddressService
{
    private const NOMINATIM_REVERSE = 'https://nominatim.openstreetmap.org/reverse';
    private const NOMINATIM_SEARCH = 'https://nominatim.openstreetmap.org/search';
    private const USER_AGENT = 'RentSpacePurwokerto/1.0 (https://rentspacepurwokerto.my.id)';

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

        // Compose clean full address
        $fullParts = array_filter([
            $detailAlamat,
            $kelurahan ? ('Kel. ' . $kelurahan) : '',
            $kecamatan ? ('Kec. ' . $kecamatan) : '',
            $kabupaten,
            $provinsi,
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
