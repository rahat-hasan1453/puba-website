{{--
  Homepage, built from Figma: PUBA-Website › Homepage v2 (node 275:25287).
  Styles: resources/css/home.css. Interactions: resources/js/home.js.
--}}
<x-layouts.app home>
  @include('home.hero')
  @include('home.intro')
  @include('home.programmes')
  @include('home.committee')
  @include('home.events')
  @include('home.gallery')
  @include('home.membership')

  @push('head')
    @vite('resources/js/home.js')
  @endpush
</x-layouts.app>
