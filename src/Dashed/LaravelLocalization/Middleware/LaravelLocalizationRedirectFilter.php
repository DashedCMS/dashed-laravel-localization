<?php

namespace Dashed\LaravelLocalization\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;

class LaravelLocalizationRedirectFilter extends LaravelLocalizationMiddlewareBase
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure                 $next
     *
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // If the URL of the request is in exceptions.
        if ($this->shouldIgnore($request)) {
            return $next($request);
        }

        $params = explode('/', $request->getPathInfo());

        // Dump the first element (empty string) as getPathInfo() always returns a leading slash
        array_shift($params);

        if (\count($params) > 0) {
            $locale = $params[0];

            if (app('laravellocalization')->checkLocaleInSupportedLocales($locale)) {
                // Een taal met een eigen domein: /en/pad op het domein van een
                // andere taal gaat permanent naar /pad op het domein van en.
                // Eerst, want ook een verborgen standaardtaal woont dan op dat domein.
                $origin = app('laravellocalization')->originForLocale($locale);
                if ($origin !== null && rtrim($origin, '/') !== rtrim($request->getSchemeAndHttpHost(), '/')) {
                    $redirection = app('laravellocalization')->getLocalizedURL($locale, $request->fullUrl());

                    return new RedirectResponse($redirection, 301, ['Vary' => 'Accept-Language']);
                }

                if (app('laravellocalization')->isHiddenDefault($locale)) {
                    $redirection = app('laravellocalization')->getNonLocalizedURL();

                    // Save any flashed data for redirect
                    app('session')->reflash();

                    // Permanent: /nl/... is never the right address when the default locale is hidden.
                    return new RedirectResponse($redirection, 301, ['Vary' => 'Accept-Language']);
                }
            }
        }

        return $next($request);
    }
}
