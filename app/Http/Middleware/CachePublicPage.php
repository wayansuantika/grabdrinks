<?php

namespace App\Http\Middleware;

use App\Services\PageCache;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class CachePublicPage
{
    public function handle(Request $request, Closure $next): Response
    {
        $cacheable = config('grabdrinks.page_cache.enabled')
            && $request->isMethod('GET')
            && ! $request->user()
            && collect($request->query())->keys()->diff(['page'])->isEmpty()
            && (! $request->has('page') || (is_string($request->query('page')) && ctype_digit($request->query('page')) && (int) $request->query('page') >= 1 && (int) $request->query('page') <= 50));

        if (! $cacheable) {
            return $next($request);
        }

        $key = PageCache::key($request->fullUrl());
        if ($html = Cache::get($key)) {
            return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8', 'X-Page-Cache' => 'HIT']);
        }

        $response = $next($request);

        if ($response->getStatusCode() === 200
            && str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            Cache::put($key, $response->getContent(), (int) config('grabdrinks.page_cache.ttl'));
            $response->headers->set('X-Page-Cache', 'MISS');
        }

        return $response;
    }
}
