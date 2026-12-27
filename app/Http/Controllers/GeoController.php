<?php

namespace App\Http\Controllers;

use App\Services\GeoAddressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GeoController extends Controller
{
    public function reverse(Request $request, GeoAddressService $geo): JsonResponse
    {
        $validated = $request->validate([
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
        ]);

        return response()->json(
            $geo->reverse((float) $validated['lat'], (float) $validated['lng'])
        );
    }

    public function search(Request $request, GeoAddressService $geo): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 3) {
            return response()->json([]);
        }

        return response()->json($geo->search($q));
    }

    public function parse(Request $request, GeoAddressService $geo): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 4) {
            return response()->json(['ok' => false, 'error' => 'Alamat terlalu singkat.']);
        }

        return response()->json($geo->parseFreeText($q));
    }
}
