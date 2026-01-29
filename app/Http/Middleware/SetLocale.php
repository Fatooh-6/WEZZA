<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Supported locales
     */
    protected array $supportedLocales = ['en', 'ar'];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get locale from session, or detect from browser, or use default
        $locale = Session::get('locale', $this->detectLocale($request));

        // Validate locale
        if (!in_array($locale, $this->supportedLocales)) {
            $locale = config('app.locale', 'en');
        }

        // Set the locale
        App::setLocale($locale);

        // Share locale with all views
        view()->share('currentLocale', $locale);
        view()->share('isRtl', $locale === 'ar');

        return $next($request);
    }

    /**
     * Detect locale from browser Accept-Language header
     */
    protected function detectLocale(Request $request): string
    {
        $acceptLanguage = $request->header('Accept-Language', '');

        foreach ($this->supportedLocales as $locale) {
            if (str_contains($acceptLanguage, $locale)) {
                return $locale;
            }
        }

        return config('app.locale', 'en');
    }
}
