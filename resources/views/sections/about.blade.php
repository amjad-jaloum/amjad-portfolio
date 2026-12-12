<section id="{{ $section['id'] }}" class="hero min-h-screen">
    <div x-data="{ shown: false }" x-intersect.full="shown = true">
        <div x-show="shown" x-transition.duration.900ms>
            <div class="hero-content flex-col sm:flex-row items-center gap-10 max-w-4xl">
                <img src="{{ asset($about['avatar'] ?? 'Img/amjad.png') }}"
                    class="size-48 sm:size-60 rounded-full border-4 border-info shadow-lg"
                    alt="{{ $about['avatar_alt'] ?? 'profile image' }}">

                <div class="text-center sm:text-left space-y-4">
                    <h1 class="text-3xl font-bold text-info">{{ $about['heading'] ?? 'About Me' }}</h1>

                    @foreach ($about['paragraphs'] ?? [] as $paragraph)
                        <p class="text-base-content leading-relaxed">
                            {!! $paragraph !!}
                        </p>
                    @endforeach

                    @if (!empty($resumes))
                        <div class="dropdown">
                            <div tabindex="-1" class="btn">
                                Download my Resume
                                <x-icon name="download" />
                            </div>
                            <ul tabindex="0" class="dropdown-content bg-base-300 min-w-fit menu mt-1 rounded-lg">
                                @foreach ($resumes as $resume)
                                    <li>
                                        @if ($resume['available'] ?? false)
                                            <a href="{{ asset($resume['path']) }}" download>
                                                {{ $resume['label'] }}
                                            </a>
                                        @else
                                            <span class="opacity-50 cursor-not-allowed">
                                                {{ $resume['label'] }}
                                            </span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
