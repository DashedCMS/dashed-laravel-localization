<?php

namespace Dashed\LaravelLocalization\Interfaces;

use Illuminate\Http\Request;

/**
 * Laat een applicatie een taal aan een domein koppelen. Op zo'n domein heeft
 * de taal geen prefix in het pad.
 */
interface LocaleDomainResolver
{
    /**
     * De taal die de host van dit verzoek vastlegt, of null (dan geldt de
     * pad-prefix zoals altijd).
     */
    public function fixedLocale(Request $request): ?string;

    /**
     * Schema en host (zonder slash) van het domein waar $locale woont, of
     * null als die taal geen eigen domein heeft.
     */
    public function originFor(string $locale): ?string;
}
