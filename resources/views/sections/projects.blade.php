<section id="{{ $section['id'] }}">
    @foreach ($projects as $project)
        <x-project-card :project="$project" />
    @endforeach
</section>
