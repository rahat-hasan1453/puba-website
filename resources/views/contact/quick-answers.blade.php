@php
    $answers = [
        ['href' => route('membership'), 'q' => 'How do I become a member?', 'go' => 'Membership guide', 'class' => '',
         'icon' => '<path d="M14.5 22h19M18 27h4M17 17h14a2.5 2.5 0 0 1 2.5 2.5v9A2.5 2.5 0 0 1 31 31H17a2.5 2.5 0 0 1-2.5-2.5v-9A2.5 2.5 0 0 1 17 17Z"/>'],
        ['href' => url('/blood-support'), 'q' => 'I need blood urgently', 'go' => 'Go to Blood support', 'class' => 'red',
         'icon' => '<path d="M24 15s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11Z"/>'],
        ['href' => route('events'), 'q' => 'How do I register for an event?', 'go' => 'Browse events', 'class' => 'end',
         'icon' => '<path d="M15.5 22h17M20 15v4M28 15v4M17.5 17h13a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2h-13a2 2 0 0 1-2-2V19a2 2 0 0 1 2-2Z"/>'],
        ['href' => '#', 'q' => 'Can my organisation partner with PUBA?', 'go' => 'Partnerships', 'class' => '',
         'icon' => '<path d="M21 19v-2a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M15 24h18M17 19h14a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H17a2 2 0 0 1-2-2v-9a2 2 0 0 1 2-2Z"/>'],
    ];
@endphp

<section class="answers">
  <div class="wrap">
    <p class="label gold">Quick answers</p>
    <h2 class="h48">You might not need to write</h2>
    <div class="qa">
      @foreach ($answers as $a)
        <a href="{{ $a['href'] }}" @class([$a['class']])>
          <svg width="48" height="48" viewBox="0 0 48 48" fill="none" aria-hidden="true"><rect width="48" height="48" rx="12" fill="#fff"/><g stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#141A24">{!! $a['icon'] !!}</g></svg>
          <h3>{{ $a['q'] }}</h3>
          <span class="go">{{ $a['go'] }}<svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3.75 9h10.5M9.75 13.5 14.25 9 9.75 4.5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg></span>
        </a>
      @endforeach
    </div>
  </div>
</section>
