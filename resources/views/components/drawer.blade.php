@props([
    'drawerSections' => [],
    'resumes' => [],
    'themes' => [],
])

<div class="drawer-side sm:hidden overflow-visible z-40">
    <label for="my-drawer-1" class="drawer-overlay bg-black/10 dark:bg-neutral/10"></label>
    <div class="flex min-h-full flex-col bg-white/10 dark:bg-neutral/10 text-base-content backdrop-blur-xl">
        <ul class="menu w-70 sm:w-fit p-4 bg-base-100 mask-b-from-10% h-screen overflow-visible">
            @foreach ($drawerSections as $section)
                <li>
                    <a href="#{{ $section['id'] }}" data-tip="{{ $section['drawer_tip'] ?? '' }}">
                        <x-icon :name="$section['icon'] ?? 'home'" />
                        <span class="sm:hidden">{{ $section['drawer_label'] ?? $section['label'] }}</span>
                    </a>
                </li>
            @endforeach

            @if (!empty($resumes))
                <li>
                    <details class="menu w-full p-0 overflow-visible" open>
                        <summary>
                            <x-icon name="download" />
                            <div role="button">Download my CV</div>
                        </summary>

                        <ul class="mt-2 space-y-1">
                            @foreach ($resumes as $resume)
                                <li>
                                    @if ($resume['available'] ?? false)
                                        <a href="{{ asset($resume['path']) }}" download class="link link-hover">
                                            {{ $resume['drawer_label'] ?? $resume['label'] }}
                                        </a>
                                    @else
                                        <span class="opacity-50 cursor-not-allowed">
                                            {{ $resume['drawer_label'] ?? $resume['label'] }}
                                        </span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </details>
                </li>
            @endif

            @if (!empty($themes))
                <li>
                    <details class="menu w-full p-0">
                        <summary>
                            <div role="button" class="flex items-center gap-2">
                                <x-icon name="theme" />
                                <span>Themes</span>
                            </div>
                        </summary>

                        <ul class="mt-2 space-y-1 max-h-59 overflow-y-auto">
                            @foreach ($themes as $value => $label)
                                <li>
                                    <input type="radio" name="theme-details"
                                        class="theme-controller btn btn-sm btn-block btn-ghost justify-start"
                                        aria-label="{{ $label }}" value="{{ $value }}" />
                                </li>
                            @endforeach
                        </ul>
                    </details>
                </li>
            @endif
        </ul>
    </div>
</div>
