{{--
  About page: Figma PUBA-Website › About (219:4403), 1728px frame.
  Hero → Our story → Vision band + Mission → Values → Journey → Executive committee
  → Reports → Closing CTA. Styles: resources/css/about-page.css.
  `flush` lets the hero run under the floating header, like the homepage.
--}}
<x-layouts.app title="About" description="PUBA is a non-political, non-profit brotherhood of graduates from every private university in Bangladesh: our story, vision, values, leadership and reports." flush>
  <div class="about-page">
    @include('about.hero')
    @include('about.story')
    @include('about.vision-mission')
    @include('about.values')
    @include('about.journey')
    @include('about.committee')
    @include('about.reports')
    @include('about.join')
  </div>
</x-layouts.app>
