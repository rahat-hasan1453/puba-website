{{--
  Blood Support. Built from blood-support.html (Figma 224:22000).
  Search, filters and donor actions are front-end only: there is no backend yet.
--}}
<x-layouts.app title="Blood Support" description="Find a verified PUBA donor by blood group and district, or post an urgent request.">
  <div class="bs">
    @include('blood-support.hero')
    @include('blood-support.network')
    @include('blood-support.results')
    @include('blood-support.actions')
    @include('blood-support.eligibility')
  </div>

  @push('head')
    {{-- White wordmark for the dark header on this page (see blood-support.css) --}}
    <style>body:has(main > .bs) .header .logo img{content:url('{{ asset('images/blood-support/logo-light.webp') }}')}</style>
  @endpush
  @push('scripts')
    @include('blood-support.script')
  @endpush
</x-layouts.app>
