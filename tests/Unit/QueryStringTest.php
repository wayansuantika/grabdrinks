<?php

namespace Tests\Unit;

use App\Support\QueryString;
use PHPUnit\Framework\TestCase;

class QueryStringTest extends TestCase
{
    public function test_merge_keeps_existing_params_and_fragment(): void
    {
        $url = QueryString::merge('https://shop.example/p/gin?variant=1#top', ['utm_source' => 'grabdrinks']);
        $this->assertSame('https://shop.example/p/gin?variant=1&utm_source=grabdrinks#top', $url);
    }

    public function test_merge_replaces_instead_of_duplicating(): void
    {
        $url = QueryString::merge('https://shop.example/p?utm_source=old&UTM_MEDIUM=x', ['utm_source' => 'grabdrinks', 'utm_medium' => 'recipe_cta']);
        $this->assertSame(1, substr_count(strtolower($url), 'utm_source='));
        $this->assertSame(1, substr_count(strtolower($url), 'utm_medium='));
        $this->assertStringContainsString('utm_source=grabdrinks', $url);
    }

    public function test_merge_does_not_mangle_dotted_keys(): void
    {
        $this->assertStringContainsString('a.b=1', QueryString::merge('https://x.example/?a.b=1', ['c' => '2']));
    }

    public function test_without_strips_utm(): void
    {
        $this->assertSame('https://x.example/p?ref=1', QueryString::without('https://x.example/p?utm_source=a&ref=1&utm_term=b'));
    }
}
