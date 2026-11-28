@props(['image' => null, 'color' => null, 'glass' => null, 'eager' => false, 'sizes' => '(min-width: 768px) 33vw, 50vw'])
<div {{ $attributes->merge(['class' => 'ph']) }} data-photo-slot>
  <x-glass-icon :glass="\App\Support\Palette::glass($glass)" class="ph-glass" />
  @if ($image)
    <img class="ph-img" src="{{ $image['src'] }}" @if($image['srcset']) srcset="{{ $image['srcset'] }}" sizes="{{ $sizes }}" @endif
         width="{{ $image['width'] }}" height="{{ $image['height'] }}" alt="{{ $image['alt'] }}"
         @if($eager) fetchpriority="high" @else loading="lazy" @endif decoding="async">
  @endif
</div>
