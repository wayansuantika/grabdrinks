<?php

namespace App\Services\Links;

use Illuminate\Http\Request;

final readonly class ClickContext
{
    public function __construct(
        public string $campaign,
        public string $medium,
        public string $content,
        public ?string $term,
    ) {}

    public static function fromRequest(Request $r, ?string $term, ?string $forceMedium = null, ?string $defaultContent = null): self
    {
        $d = config('grabdrinks.utm.defaults');
        $str = fn (string $k) => is_string($v = $r->query($k)) ? $v : null;

        return new self(
            campaign: UtmSanitizer::value($str('r')) ?? $d['campaign'],
            medium: $forceMedium ?? UtmSanitizer::fromList($str('m'), 'mediums', $d['medium']),
            content: UtmSanitizer::fromList($str('p'), 'contents', $defaultContent ?? $d['content']),
            term: UtmSanitizer::value($term),
        );
    }

    public static function make(string $campaign, string $medium, string $content, ?string $term = null): self
    {
        return new self($campaign, $medium, $content, $term);
    }
}
