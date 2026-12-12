{{--
  Membership page: Figma PUBA-Website › Membership (219:13250), 1728px frame.
  Hero + stats → Benefits → How to join → Member voices → FAQ → Closing CTA.
  Styles: resources/css/membership-page.css.
  `flush` lets the dark hero run under the floating header, and header="dark"
  switches the header to its white-text variant to sit on it.
--}}
<x-layouts.app title="Membership" description="Join PUBA: one membership connects you with 2,000+ graduates from 40+ private universities, with reunions, career forums, the blood network, the welfare fund and a digital member card." flush header="dark">
  <div class="membership-page">
    @include('membership.hero')
    @include('membership.benefits')
    @include('membership.how-to-join')
    @include('membership.voices')
    @include('membership.faq')
    @include('membership.cta')
  </div>
</x-layouts.app>
