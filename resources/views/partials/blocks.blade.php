@foreach ($blocks as $b)
  @switch($b['type'])
    @case('markdown')
      <div class="prose-gd text-body-lg [&_li]:mt-2 [&_ul]:list-disc [&_ul]:pl-6 [&_strong]:font-semibold [&_strong]:text-ink">{!! $b['html'] !!}</div>
      @break
    @case('callout')
      <p class="rounded-card bg-sunset-50 p-5 font-display text-lg">{{ $b['text'] }}</p>
      @break
    @case('recipe_card')
      <div class="max-w-xs"><x-recipe-card :recipe="$b['recipe']" /></div>
      @break
    @case('product_card')
      <div>
        <p class="mb-2 text-xs text-ink-soft">We may earn from this link. <a href="{{ url('/disclosure') }}" class="link">How it works</a></p>
        <x-product-card :product="$b['product']" :headline="$b['headline']" />
      </div>
      @break
  @endswitch
@endforeach
