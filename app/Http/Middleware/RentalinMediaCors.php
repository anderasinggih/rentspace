<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RentalinMediaCors
{
    public function handle(Request $request, Closure $next): Response
    {
        $allowedOrigin = $this->resolveAllowedOrigin($request);

        if ($request->isMethod('OPTIONS')) {
            $response = response()->noContent(204);
        } else {
            $response = $next($request);
        }

        $response->headers->set('Access-Control-Allow-Origin', $allowedOrigin);
        $response->headers->set('Access-Control-Allow-Methods', 'POST, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Api-Key, Accept');
        $response->headers->set('Access-Control-Max-Age', '86400');
        $response->headers->set('Vary', 'Origin');

        return $response;
    }

    private function resolveAllowedOrigin(Request $request): string
    {
        $configured = (string) config('services.rentalin.web_origin', 'https://rentalin-mu.vercel.app');
        $origins = array_values(array_filter(array_map(
            fn ($item) => rtrim(trim($item), '/'),
            explode(',', $configured)
        )));

        $defaultOrigin = $origins[0] ?? 'https://rentalin-mu.vercel.app';
        $requestOrigin = rtrim((string) $request->headers->get('Origin', ''), '/');

        if ($requestOrigin !== '' && in_array($requestOrigin, $origins, true)) {
            return $requestOrigin;
        }

        return $defaultOrigin;
    }
}
