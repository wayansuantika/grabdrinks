@props(['glass' => 'rocks'])
{{-- Outline glass icons, 2px stroke with round joins, matching the logo's even outline. --}}
<svg viewBox="0 0 48 64" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes }}>
  @switch($glass)
    @case('highball')<path d="M12 6h24l-3 52H15z"/><path d="M13.5 24h21"/><path d="M28 2l-4 30"/>@break
    @case('coupe')<path d="M6 10h36c0 12-8 20-18 20S6 22 6 10z"/><path d="M24 30v24M14 58h20"/>@break
    @case('martini')<path d="M6 8h36L24 32z"/><path d="M24 32v22M14 58h20"/><circle cx="30" cy="14" r="2"/>@break
    @case('wine')<path d="M12 6h24c0 16-5 26-12 26S12 22 12 6z"/><path d="M13 16h22"/><path d="M24 32v22M15 58h18"/>@break
    @case('pint')<path d="M10 6h28l-4 52H14z"/><path d="M11 14h26"/>@break
    @default<path d="M8 22h32l-3 34H11z"/><rect x="15" y="30" width="12" height="12" rx="2"/><path d="M34 14c4 0 6 3 6 6"/>
  @endswitch
</svg>
