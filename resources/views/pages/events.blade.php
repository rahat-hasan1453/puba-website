{{--
  Events page. Built from Figma: PUBA-Website › Events (224:21590),
  with events.html as the reference export. Sections live in resources/views/events/,
  content in config/events.php, styles in resources/css/events-page.css.
--}}
<x-layouts.app title="Events" description="Reunions, seminars, blood drives and cultural evenings organised by members, for members and their families.">
  <div class="events-page">
    @include('events.hero', ['featured' => config('events.featured')])
    @include('events.upcoming', ['filters' => config('events.filters'), 'events' => config('events.upcoming')])
    @include('events.past', ['albums' => config('events.past')])
    @include('events.closing')
  </div>
  @push('scripts')
    @vite('resources/js/line-draw.js')
    @include('events.filter-script')
  @endpush
</x-layouts.app>
