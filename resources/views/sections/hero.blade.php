<section class="hero min-h-screen" id="{{ $section['id'] }}">
    <div class="w-full h-full"></div>
    <div x-data="{ shown: false }" x-intersect="shown = true">
        <div x-show="shown" x-transition.duration.900ms>
            <div class="hero-content max-w-md sm:max-w-4xl flex-col sm:flex-row">
                <div class="sm:flex-1 text-center sm:text-start">
                    <h1 class="text-6xl font-bold">
                        <span class="text-info block">{{ $hero['greeting'] ?? 'Hello,' }}</span>{{ $hero['name'] ?? "I'm Amgad" }}
                    </h1>
                    <p class="py-6">
                        {{ implode(' | ', $hero['roles'] ?? []) }}
                    </p>
                </div>

                @if (!empty($hero['code_mockup']['skills']))
                    <div
                        class="mockup-code bg-base-200 text-base-content hidden sm:block w-1/3 mask-b-from-90% mask-r-from-0% mask-radial-from-30% mask-radial-at-left transition-all duration-700">
                        <pre data-prefix="$"><code><span class="text-secondary">enum</span> <span class="text-info font-bold">{{ $hero['code_mockup']['enum_name'] ?? 'CoreSkills' }}</span> {</code></pre>
                        @foreach ($hero['code_mockup']['skills'] as $skill)
                            <pre data-prefix=">"><code>  <span>{{ $skill }}</span>{{ $loop->last ? '' : ',' }}</code></pre>
                        @endforeach
                        <pre data-prefix="$"><code>}</code></pre>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
