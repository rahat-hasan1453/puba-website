@props(['title' => null, 'description' => null, 'home' => false, 'header' => null, 'flush' => false /* flush: first section runs under the floating header (no 88px offset) */])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' | ' : '' }}PUBA{{ $title ? '' : ' | Private University Brothers Association' }}</title>
    <meta name="description" content="{{ $description ?? 'A community built on mutual respect, trust, brotherhood and cooperation, connecting graduates of every private university in Bangladesh.' }}">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body @class(['inner-page' => ! $home, 'flush' => $flush])>
    <a class="skip" href="#main">Skip to content</a>
    @include('partials.icons')
    {{-- header: 'dark' or 'light'; the homepage opens on a photo, so it defaults to dark --}}
    <x-site-header :theme="$header ?? ($home ? 'dark' : 'light')" />

    <main id="main">
        {{ $slot }}
    </main>

    <x-site-footer />
    @stack('scripts')
</body>
</html>
