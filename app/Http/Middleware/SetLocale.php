<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    protected array $supported = ['ar', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $this->resolveLocale($request);
        app()->setLocale($locale);

        $response = $next($request);
        $response->headers->set('Content-Language', $locale);

        return $response;
    }

    protected function resolveLocale(Request $request): string
    {
        // 1) Query param (أعلى أولوية — مفيد للاختبار)
        if ($q = $request->query('locale')) {
            $q = substr($q, 0, 2);
            if (in_array($q, $this->supported, true)) {
                return $q;
            }
        }

        // 2) Accept-Language header: "ar-SY,ar;q=0.9,en;q=0.8"
        $header = $request->header('Accept-Language', '');
        foreach (explode(',', $header) as $part) {
            $code = substr(trim(explode(';', $part)[0]), 0, 2);
            if (in_array($code, $this->supported, true)) {
                return $code;
            }
        }

        return config('app.locale', 'ar');
    }
}