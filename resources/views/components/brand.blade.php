@props([
    'meta' => config('portfolio.meta'),
])

<a href="#" {{ $attributes->merge(['class' => 'text-xl btn btn-ghost font-mono']) }}>
    <p>{{ $meta['brand_prefix'] ?? '<Amgad' }}<span class="text-info">{{ $meta['brand_accent'] ?? '/' }}</span>{{ $meta['brand_suffix'] ?? '>' }}</p>
</a>
