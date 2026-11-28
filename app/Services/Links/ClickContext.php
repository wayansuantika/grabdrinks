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

        return new self(
            campaign: UtmSanitizer::value($r->query('r')) ?? $d['campaign'],
            medium: $forceMedium ?? UtmSanitizer::fromList($r->query('m'), 'mediums', $d['medium']),
            content: UtmSanitizer::fromList($r->query('p'), 'contents', $defaultContent ?? $d['content']),
            term: UtmSanitizer::value($term),
        );
    }

    public static function make(string $campaign, string $medium, string $content, ?string $term = null): self
    {
        return new self($campaign, $medium, $content, $term);
    }
}
