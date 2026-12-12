<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $meta['title'] ?? config('app.name') }}</title>
    @if (!empty($meta['description']))
        <meta name="description" content="{{ $meta['description'] }}">
    @endif

    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="text-base-content">
    <div class="drawer drawer-end lg:drawer-open bg-cover bg-fixed bg-base-100"
        style="background-image: url('{{ asset($meta['background_image'] ?? 'Img/Pngtree.png') }}');">
        <input type="checkbox" id="my-drawer-1" class="drawer-toggle">

        <div class="drawer-content backdrop-blur-xl">
            <x-navbar :meta="$meta" :nav-sections="$navSections" />

            <main>
                @yield('content')
            </main>
        </div>

        <x-drawer :drawer-sections="$drawerSections" :resumes="$resumes" :themes="$themes" />
    </div>
</body>

</html>
