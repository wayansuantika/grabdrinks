@props(['variant' => 'green', 'width' => 150])
{{-- Master GRAB DRINKS logo from the design system (Assets > Logos). Minimum 120px wide on screen. --}}
<img src="{{ asset('images/grab-drinks-logo-'.$variant.'-300.webp') }}"
     srcset="{{ asset('images/grab-drinks-logo-'.$variant.'-300.webp') }} 300w, {{ asset('images/grab-drinks-logo-'.$variant.'-600.webp') }} 600w"
     sizes="{{ max(120, $width) }}px" width="{{ max(120, $width) }}" height="{{ round(max(120, $width) * 497 / 1475) }}"
     alt="GRAB DRINKS" {{ $attributes->merge(['class' => 'h-auto']) }} decoding="async">
