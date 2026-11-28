<?php

namespace App\Support;

/**
 * URL query helpers that never duplicate a parameter and never mangle keys
 * (parse_str would turn "a.b" into "a_b").
 */
class QueryString
{
    /** @param array<string, scalar|null> $params */
    public static function merge(string $url, array $params): string
    {
        $parts = parse_url($url);
        if ($parts === false) {
            return $url;
        }
        $incoming = [];
        foreach ($params as $k => $v) {
            if ($v === null || $v === '') {
                continue;
            }
            $incoming[strtolower((string) $k)] = [(string) $k, (string) $v];
        }

        $pairs = [];
        foreach (self::pairs($parts['query'] ?? '') as [$rawKey, $rawPair]) {
            if (! isset($incoming[strtolower($rawKey)])) {
                $pairs[] = $rawPair;
            }
        }
        foreach ($incoming as [$k, $v]) {
            $pairs[] = rawurlencode($k).'='.rawurlencode($v);
        }

        return self::build($parts, implode('&', $pairs));
    }

    public static function without(string $url, string $prefix = 'utm_'): string
    {
        $parts = parse_url($url);
        if ($parts === false || ! isset($parts['query'])) {
            return $url;
        }
        $pairs = [];
        foreach (self::pairs($parts['query']) as [$rawKey, $rawPair]) {
            if (! str_starts_with(strtolower($rawKey), strtolower($prefix))) {
                $pairs[] = $rawPair;
            }
        }

        return self::build($parts, implode('&', $pairs));
    }

    /** @return array<string, string> decoded key => decoded value (last wins) */
    public static function parse(string $url): array
    {
        $out = [];
        foreach (self::pairs((string) parse_url($url, PHP_URL_QUERY)) as [$key, $pair]) {
            $value = str_contains($pair, '=') ? substr($pair, strpos($pair, '=') + 1) : '';
            $out[$key] = rawurldecode(str_replace('+', ' ', $value));
        }

        return $out;
    }

    /** @return list<array{0:string,1:string}> */
    private static function pairs(string $query): array
    {
        $out = [];
        foreach (explode('&', $query) as $pair) {
            if ($pair === '') {
                continue;
            }
            $key = explode('=', $pair, 2)[0];
            $out[] = [rawurldecode(str_replace('+', ' ', $key)), $pair];
        }

        return $out;
    }

    private static function build(array $p, string $query): string
    {
        $url = '';
        if (isset($p['scheme'])) {
            $url .= $p['scheme'].'://';
        }
        if (isset($p['user'])) {
            $url .= $p['user'].(isset($p['pass']) ? ':'.$p['pass'] : '').'@';
        }
        $url .= $p['host'] ?? '';
        if (isset($p['port'])) {
            $url .= ':'.$p['port'];
        }
        $url .= $p['path'] ?? '';
        if ($query !== '') {
            $url .= '?'.$query;
        }
        if (isset($p['fragment'])) {
            $url .= '#'.$p['fragment'];
        }

        return $url;
    }
}
