{{-- Hero: intro with the Icon/Events/Gathering line icon, then the featured event (Figma 224:21592) --}}
<section class="ev-hero" aria-labelledby="ev-title">
  <div class="wrap">
    <img class="ev-stripes" src="{{ asset('images/events/hero-stripes.webp') }}" width="897" height="765" alt="">
    <div class="ev-intro">
      <div>
        <nav class="ev-crumb" aria-label="Breadcrumb">
          <a href="{{ route('home') }}">Home</a>
          <svg class="icon" width="12" height="12" viewBox="0 0 12 12" stroke-width=".75" aria-hidden="true"><path d="M4.5 3 7.5 6l-3 3"/></svg>
          <span aria-current="page">Events</span>
        </nav>
        <h1 id="ev-title">Gatherings that bring us home.</h1>
      </div>
      <div class="ev-side" data-draw-card>
        {{-- A date on the calendar leads to people gathering; draws itself in (resources/js/line-draw.js) --}}
        <img class="ev-line" data-draw data-draw-spread="1.4" src="{{ asset('images/events/line-gathering.svg') }}" width="200" height="80" alt="">
        <p>Reunions, seminars, blood drives and cultural evenings — organised by members, for members and their families.</p>
        <a class="ev-sub" href="#"><svg class="icon" width="18" height="18" viewBox="0 0 18 18" stroke-width="1.125" aria-hidden="true"><path d="M3.75 3.75h10.5c.828 0 1.5.672 1.5 1.5v9c0 .828-.672 1.5-1.5 1.5H3.75c-.828 0-1.5-.672-1.5-1.5v-9c0-.828.672-1.5 1.5-1.5ZM12 2.25v3M6 2.25v3M2.25 7.5h13.5M9 9.75v3.75M7.125 11.625h3.75"/></svg>Subscribe to the events calendar</a>
      </div>
    </div>

    <article class="ev-featured" aria-labelledby="ev-f-title">
      <div class="ev-f-photo">
        <img src="{{ asset($featured['photo']) }}" width="1300" height="601" alt="{{ $featured['photo_alt'] }}">
        <span class="ev-chip"><span class="dot" aria-hidden="true"></span>{{ $featured['chip'] }}</span>
      </div>
      <div class="ev-f-info">
        <div class="ev-f-stack">
          <p class="ev-date big"><b>{{ $featured['day'] }}</b>{{ $featured['month'] }}</p>
          <div>
            <p class="eyebrow">Featured event</p>
            <h2 id="ev-f-title">{{ $featured['title'] }}</h2>
          </div>
          <ul class="ev-meta">
            <li><svg class="icon" width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M3.333 3.333h9.334c.736 0 1.333.597 1.333 1.334v8c0 .736-.597 1.333-1.333 1.333H3.333A1.333 1.333 0 0 1 2 12.667v-8c0-.737.597-1.334 1.333-1.334ZM10.667 2v2.667M5.333 2v2.667M2 6.667h12"/></svg>{{ $featured['when'] }}</li>
            <li><svg class="icon" width="16" height="16" aria-hidden="true"><use href="#ev-pin"/></svg>{{ $featured['where'] }}</li>
          </ul>
          @if ($next)
            @include('events.countdown', ['next' => $next, 'featured' => $featured])
          @endif
          <p class="ev-going">@include('events.faces', ['count' => 4]){{ $featured['going'] }} members going</p>
        </div>
        <div class="ev-row">
          <a class="btn btn-navy" href="#"><svg class="icon" width="20" height="20" viewBox="0 0 20 20" stroke-width="1.5" aria-hidden="true"><path d="M3.333 5.833c0-.46.373-.833.834-.833h11.666c.46 0 .834.373.834.833V8.03a2.083 2.083 0 0 0 0 3.94v2.197c0 .46-.373.833-.834.833H4.167a.833.833 0 0 1-.834-.833V11.97a2.083 2.083 0 0 0 0-3.94V5.833ZM12.5 5v1.667M12.5 9.167v1.666M12.5 13.333V15"/></svg>Get your ticket</a>
          @php
            // One-event calendar file, so "Add to calendar" works in any calendar app
            $ics = fn ($t) => \Illuminate\Support\Carbon::parse($t)->utc()->format('Ymd\THis\Z');
            $calendar = implode("\r\n", [
              'BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//PUBA//Events//EN', 'BEGIN:VEVENT',
              'UID:'.$ics($featured['starts_at']).'-winter-fest@puba', 'DTSTAMP:'.now()->utc()->format('Ymd\THis\Z'),
              'DTSTART:'.$ics($featured['starts_at']), 'DTEND:'.$ics($featured['ends_at']),
              'SUMMARY:'.$featured['title'], 'LOCATION:'.str_replace(',', '\,', $featured['where']),
              'END:VEVENT', 'END:VCALENDAR',
            ]);
          @endphp
          <a class="btn btn-line" href="data:text/calendar;charset=utf-8,{{ rawurlencode($calendar) }}" download="puba-winter-fest-2027.ics"><svg class="icon" width="20" height="20" viewBox="0 0 20 20" stroke-width="1.5" aria-hidden="true"><path d="M4.167 4.167h11.666c.92 0 1.667.746 1.667 1.666v10c0 .92-.746 1.667-1.667 1.667H4.167c-.92 0-1.667-.746-1.667-1.667v-10c0-.92.746-1.666 1.667-1.666ZM13.333 2.5v3.333M6.667 2.5v3.333M2.5 8.333h15M10 10.833v4.167M7.917 12.917h4.166"/></svg>Add to calendar</a>
        </div>
      </div>
    </article>
  </div>

  <svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="ev-clock" viewBox="0 0 16 16"><path d="M14 8A6 6 0 1 1 2 8a6 6 0 0 1 12 0Z"/><path d="M8 4.667V8l2 1.333"/></symbol>
    <symbol id="ev-pin" viewBox="0 0 16 16"><path d="M8 14S3.333 9.867 3.333 6.333a4.667 4.667 0 0 1 9.334 0C12.667 9.867 8 14 8 14Z"/><path d="M9.667 6.333a1.667 1.667 0 1 1-3.334 0 1.667 1.667 0 0 1 3.334 0Z"/></symbol>
    <symbol id="ev-arrow" viewBox="0 0 18 18"><path stroke-width="1.125" d="M3.75 9h10.5M9.75 13.5 14.25 9 9.75 4.5"/></symbol>
  </svg>
</section>
