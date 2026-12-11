{{-- Upcoming events: filter chips + card grid (Figma 224:21758); filtering in events/filter-script --}}
<section class="ev-upcoming" id="upcoming" aria-labelledby="ev-up-title">
  <div class="wrap">
    <p class="eyebrow mute">What’s on</p>
    <h2 id="ev-up-title">Upcoming events</h2>

    <div class="ev-filters" role="group" aria-label="Filter events">
      @foreach ($filters as $key => $label)
        <button type="button" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" data-f="{{ $key }}">{{ $label }}</button>
      @endforeach
    </div>

    <ul class="ev-grid" aria-live="polite">
      @foreach ($events as $e)
        <li class="ev-card" data-cat="{{ $e['cat'] }}">
          <div class="ev-photo">
            <img src="{{ asset('images/events/'.$e['photo']) }}" alt="" loading="lazy">
            <p class="ev-date"><b>{{ $e['day'] }}</b>{{ $e['month'] }}</p>
            <span class="ev-tag {{ $e['tone'] }}">{{ $e['tag'] }}</span>
          </div>
          <div class="ev-body">
            <h3>{{ $e['title'] }}</h3>
            <ul class="ev-meta">
              <li><svg class="icon" width="16" height="16" aria-hidden="true"><use href="#ev-clock"/></svg>{{ $e['when'] }}</li>
              <li><svg class="icon" width="16" height="16" aria-hidden="true"><use href="#ev-pin"/></svg>{{ $e['where'] }}</li>
            </ul>
            <div class="ev-foot">
              <p class="ev-going sm">@include('events.faces', ['count' => 3]){{ $e['going'] }} going</p>
              <a class="ev-reg" href="#">Register<span class="sr"> for {{ $e['title'] }}</span><svg class="icon" width="18" height="18" aria-hidden="true"><use href="#ev-arrow"/></svg></a>
            </div>
          </div>
        </li>
      @endforeach
    </ul>

    <p class="ev-none" hidden>No upcoming events in this category yet. <button type="button" class="link" data-reset>Show all events</button></p>
    <div class="ev-more"><button type="button" class="btn btn-line">Load more events</button></div>
  </div>
</section>
