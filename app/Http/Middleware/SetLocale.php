<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    protected array $supportedLocales = ['id', 'en', 'ar'];

    /**
     * Detect locale prefix from URL (/id/..., /en/..., /ar/...) with fallback to 'id'.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $segment = $request->segment(1);
        $locale = in_array($segment, $this->supportedLocales, true) ? $segment : 'id';

        App::setLocale($locale);
        URL::defaults(['locale' => $locale]);

        return $next($request);
    }
}
