{{--
  Homepage. Sections come from puba-homepage.html, except About,
  which follows Figma (PUBA-Website › Homepage v1, node 218:3852).
--}}
<x-layouts.app home>
  <div class="top">
    <div class="hero-bg"></div>
    <img class="blob" src="{{ asset('images/home/blob.webp') }}" alt="">
    @include('home.hero')
    @include('home.about')
  </div>

  @include('home.what-we-do')
  @include('home.committee')
  @include('home.gallery')
  @include('home.events')
  @include('home.membership')

  @push('head')
    @vite('resources/js/home.js')
  @endpush
</x-layouts.app>
