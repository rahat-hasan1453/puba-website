{{--
  Days / hours / minutes until the next event. Rendered with the server's numbers
  (works without JS); events/countdown-script keeps it ticking.
--}}
@php
  $left = max(0, now()->diffInMinutes($next['start'], false));
  $units = ['d' => [intdiv($left, 1440), 'Days'], 'h' => [intdiv($left % 1440, 60), 'Hours'], 'm' => [$left % 60, 'Mins']];
  $isFeatured = $next['title'] === str_replace('PUBA ', '', $featured['title']);
@endphp
<div class="ev-countdown" data-countdown="{{ $next['start']->toIso8601String() }}">
  <p class="ev-cd-label">{{ $isFeatured ? 'Starts in' : 'Next up: '.$next['title'].' in' }}</p>
  <p class="ev-cd-units" role="timer" aria-live="off">
    @foreach ($units as $key => [$value, $label])
      <span class="ev-cd-unit"><b data-unit="{{ $key }}">{{ str_pad($value, 2, '0', STR_PAD_LEFT) }}</b>{{ $label }}</span>
      @unless ($loop->last)<span class="ev-cd-sep" aria-hidden="true">:</span>@endunless
    @endforeach
  </p>
</div>
