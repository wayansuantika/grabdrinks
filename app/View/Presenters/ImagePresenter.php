<?php

namespace App\View\Presenters;

class ImagePresenter
{
    /** @return array{src:string,srcset:?string,width:int,height:int,alt:string}|null */
    public static function hero(?string $path, ?array $meta, string $alt): ?array
    {
        if (! $path) {
            return null;
        }
        $url = str_starts_with($path, 'http') ? $path : asset('storage/'.$path);
        $srcset = null;
        if (! str_starts_with($path, 'http') && ! empty($meta['variants'])) {
            $info = pathinfo($path);
            $srcset = collect($meta['variants'])->map(fn ($w) => asset('storage/'.$info['dirname'].'/'.$info['filename'].'-'.$w.'.webp').' '.$w.'w')->implode(', ');
        }

        return [
            'src' => $url,
            'srcset' => $srcset,
            'width' => (int) ($meta['w'] ?? 1200),
            'height' => (int) ($meta['h'] ?? 900),
            'alt' => $alt,
        ];
    }
}
