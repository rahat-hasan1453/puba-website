{{--
  Gallery page. No Figma frame yet: it follows the Events page's language.
  Photos in config/gallery.php, styles in resources/css/gallery.css.
--}}
<x-layouts.app title="Gallery" description="Photos from PUBA reunions, iftars, blood drives and family days, captured by members.">
  <div class="gallery-page">
    @include('gallery.intro')
    @include('gallery.photos', ['photos' => config('gallery.photos')])
  </div>
  <div class="events-page">
    @include('events.closing')
  </div>
  @push('scripts')
    @include('gallery.lightbox')
  @endpush
</x-layouts.app>
