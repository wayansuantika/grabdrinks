@props(['image' => null, 'color' => null, 'glass' => null, 'eager' => false, 'sizes' => '(min-width: 768px) 33vw, 50vw'])
@php($pal = \App\Support\Palette::placeholder($color, $glass))
<div {{ $attributes->merge(['class' => 'ph']) }} style="{{ $pal['style'] }}" data-photo-slot>
  <svg class="ph-glass" viewBox="0 0 120 160" aria-hidden="true"><use href="#g-{{ $pal['glass'] }}"/></svg>
  @if ($image)
    <img class="ph-img" src="{{ $image['src'] }}" @if($image['srcset']) srcset="{{ $image['srcset'] }}" sizes="{{ $sizes }}" @endif
         width="{{ $image['width'] }}" height="{{ $image['height'] }}" alt="{{ $image['alt'] }}"
         @if($eager) fetchpriority="high" @else loading="lazy" @endif decoding="async">
  @endif
</div>
