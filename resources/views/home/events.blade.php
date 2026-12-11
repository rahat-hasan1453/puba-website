@php
    $events = [
        ['15', 'JAN', 'Cultural', ['Winter Fest & Cultural', 'Evening 2027'], 'Fri · Dhaka', 'event-winter-fest.webp', false],
        ['24', 'JAN', 'Blood drive', ['Blood donation camp — Dhanmondi chapter'], 'Thu · Dhanmondi', 'event-blood-camp.webp', false],
        ['07', 'FEB', 'Seminar', ['Career talk: breaking into', 'fintech'], 'Sun · Gulshan', 'event-career.webp', true],
        ['20', 'FEB', 'Reunion', ['Iftar mahfil 2027', 'with families'], 'Sat · Banani', 'event-iftar.webp', false],
    ];
@endphp

{{-- Titles are split where Figma breaks them --}}
{{-- Events carousel (Figma 275:25587): the track bleeds off the right edge --}}
<section class="h-events" id="events">
  <div class="wrap h-head">
    <div>
      <p class="eyebrow">Coming up</p>
      <h2>Next gatherings</h2>
    </div>
    <div class="h-carousel-nav">
      <a class="h-link" href="{{ route('events') }}">All events<img src="{{ asset('images/home2/arrow-link.svg') }}" width="18" height="18" alt=""></a>
      <button type="button" class="h-arrow h-prev" aria-label="Previous events" aria-controls="event-track"><img src="{{ asset('images/home2/arrow-left.svg') }}" width="20" height="20" alt=""></button>
      <button type="button" class="h-arrow h-next" aria-label="Next events" aria-controls="event-track"><img src="{{ asset('images/home2/arrow-right-white.svg') }}" width="20" height="20" alt=""></button>
    </div>
  </div>

  <ul class="h-track" id="event-track">
    @foreach ($events as [$day, $month, $tag, $title, $where, $img, $lowScrim])
      <li @class(['h-poster', 'h-poster-low' => $lowScrim])>
        <img class="bg" src="{{ asset('images/home2/'.$img) }}" alt="" loading="lazy">
        <div class="h-poster-top">
          <span class="h-day"><b>{{ $day }}</b>{{ $month }}</span>
          <span class="h-pill">{{ $tag }}</span>
        </div>
        <div class="h-poster-body">
          <h3>{!! collect($title)->map(fn ($line) => e($line))->join('<br>') !!}</h3>
          <p>{{ $where }}</p>
          <a class="btn btn-glass h-register" href="{{ route('events') }}">Register<span class="sr"> for {{ implode(' ', $title) }}</span></a>
        </div>
      </li>
    @endforeach
  </ul>
</section>
