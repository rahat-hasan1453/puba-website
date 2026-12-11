{{--
  About page. Built from Figma: PUBA-Website › Design › About (219:4403),
  with about.html as the reference export. Sections live in resources/views/about/.
--}}
<x-layouts.app title="About" description="Our story, vision, values and the 2025–27 executive committee of the Private University Brothers Association.">
  <div class="about-page">
    @include('about.hero')
    @include('about.story')
    @include('about.vision')
    @include('about.mission')
    @include('about.values')
    @include('about.journey')
    @include('about.committee')
    @include('about.reports')
    @include('about.join')
  </div>
  @push('scripts')
    @vite('resources/js/line-draw.js')
  @endpush
</x-layouts.app>
