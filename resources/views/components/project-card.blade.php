@props(['project'])

@php
    $screenshots = $project['screenshots'] ?? [];
    $hasScreenshots = count($screenshots) > 0;
@endphp

<div class="my-32" x-data="{ showScreenshots: false }">
    <div class="hero">
        <div class="hero-content max-w-md sm:max-w-4xl flex-col sm:flex-row">
            <div x-data="{ shown: false }" x-intersect.full="shown = true">
                <div x-show="shown" x-transition.duration.900ms>
                    <div class="card sm:card-side w-full sm:h-90 {{ $project['surface_class'] ?? 'bg-white/5' }} shadow-2xl">
                        <figure class="flex-shrink-0">
                            <img src="{{ asset($project['thumbnail']) }}" class="h-full object-cover"
                                alt="{{ $project['thumbnail_alt'] ?? $project['title'] }}" />
                        </figure>

                        <div class="card-body">
                            <h2 class="card-title text-md text-base-content">
                                {{ $project['title'] }}
                            </h2>
                            <span class="text-sm text-base-content/80">{{ $project['subtitle'] }}</span>

                            <p class="overflow-auto">
                                {{ $project['description'] }}
                            </p>

                            <div class="card-actions justify-end">
                                @if ($hasScreenshots)
                                    <button type="button" class="btn btn-ghost flex-1 sm:flex-none sm:w-full"
                                        @click="showScreenshots = !showScreenshots">
                                        <span x-text="showScreenshots ? 'Hide' : 'Screenshots'"></span>
                                    </button>
                                    <a href="{{ $project['github_url'] }}" target="_blank" rel="noopener noreferrer"
                                        class="btn flex-1">
                                        Visit on <i class="fa-brands fa-github fa-lg"></i>
                                    </a>
                                @else
                                    <button type="button"
                                        class="btn btn-ghost flex-1 sm:flex-none sm:w-full tooltip tooltip-bottom sm:hidden"
                                        data-tip="Coming Soon" @click="showScreenshots = !showScreenshots">
                                        Screenshots
                                    </button>
                                    <a href="{{ $project['github_url'] }}" target="_blank" rel="noopener noreferrer"
                                        class="btn flex-1">
                                        Visit on <i class="fa-brands fa-github fa-lg"></i>
                                    </a>
                                    <button type="button"
                                        class="btn btn-ghost flex-1 sm:flex-none sm:w-full tooltip sm:tooltip-right hidden sm:flex"
                                        data-tip="Coming Soon" @click="showScreenshots = !showScreenshots">
                                        Screenshots
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($hasScreenshots)
        <div class="hero" x-show="showScreenshots" x-transition>
            <div class="hero-content flex flex-col">
                <p>Screenshots</p>
                <div class="carousel carousel-center bg-white/10 backdrop-blur rounded-box max-w-full space-x-4 p-4 shadow">
                    @foreach ($screenshots as $screenshot)
                        <div class="carousel-item">
                            <img src="{{ asset($screenshot) }}" class="rounded-box h-42 sm:h-82"
                                alt="{{ $project['title'] }} screenshot" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
