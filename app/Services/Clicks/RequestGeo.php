<?php

namespace App\Services\Clicks;

use Illuminate\Http\Request;

class RequestGeo
{
    public static function country(Request $r): ?string
    {
        // Country headers are only believable when set by a trusted proxy (CDN), never by the client.
        foreach ($r->isFromTrustedProxy() ? config('grabdrinks.geo.country_headers') : [] as $h) {
            $v = strtoupper(trim((string) $r->header($h)));
            if (preg_match('/^[A-Z]{2}$/', $v) && ! in_array($v, ['XX', 'T1'], true)) {
                return $v;
            }
        }
        foreach (explode(',', (string) $r->header('Accept-Language')) as $tag) {
            $tag = trim(explode(';', $tag)[0]);
            if (preg_match('/^[a-z]{2,3}[-_]([A-Za-z]{2})$/i', $tag, $m)) {
                return strtoupper($m[1]);
            }
            if (strtolower($tag) === 'id') {
                return 'ID';
            }
        }

        return null;
    }
}
