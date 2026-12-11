{{--
  Events page. Built from Figma: PUBA-Website › Events (224:21590),
  with events.html as the reference export. Sections live in resources/views/events/,
  content in config/events.php, styles in resources/css/events-page.css.
--}}
@php
  // The soonest event that hasn't started yet drives the hero countdown
  $next = collect(config('events.upcoming'))
      ->map(fn ($e) => $e + ['start' => \Illuminate\Support\Carbon::parse($e['starts_at'])])
      ->filter(fn ($e) => $e['start']->isFuture())
      ->sortBy('start')
      ->first();
@endphp
<x-layouts.app title="Events" description="Reunions, seminars, blood drives and cultural evenings organised by members, for members and their families.">
  <div class="events-page">
    @include('events.hero', ['featured' => config('events.featured'), 'next' => $next])
    @include('events.upcoming', ['filters' => config('events.filters'), 'events' => config('events.upcoming')])
    @include('events.past', ['albums' => config('events.past')])
    @include('events.closing')
  </div>
  @push('scripts')
    @vite('resources/js/line-draw.js')
    @include('events.filter-script')
    @include('events.countdown-script')
  @endpush
</x-layouts.app>
