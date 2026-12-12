<div x-data="{ shown: false }" x-intersect.full="shown = true">
    <div x-show="shown" x-transition.duration.900ms>
        <footer id="{{ $section['id'] }}" class="footer footer-center bg-transparent py-10">
            <aside>
                <x-brand :meta="$meta" />
            </aside>
            <nav class="grid-flow-col">
                @foreach ($socials as $social)
                    <a href="{{ $social['url'] }}"
                        @if ($social['external'] ?? false) target="_blank" rel="noopener noreferrer" @endif
                        aria-label="{{ $social['label'] }}"
                        class="hover:text-info transition-colors">
                        <i class="{{ $social['icon_class'] }}"></i>
                    </a>
                @endforeach
            </nav>
        </footer>
    </div>
</div>
