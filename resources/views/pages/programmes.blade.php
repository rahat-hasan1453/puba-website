{{--
  Programmes page, built from programmes.html (Figma 222:16098).
  Styles: resources/css/programmes.css, scoped under .programmes.
--}}
<x-layouts.app title="Programmes" description="Brotherhood & communication, education & professional development, and welfare & national development.">
  <div class="programmes">
    @include('programmes.intro')
    @include('programmes.brotherhood')
    @include('programmes.education')
    @include('programmes.welfare')
    @include('programmes.blood-support')
    @include('programmes.get-involved')
  </div>

  @push('head')
    @vite(['resources/js/programmes.js', 'resources/js/home.js'])
  @endpush
</x-layouts.app>
