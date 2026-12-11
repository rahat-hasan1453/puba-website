@php
    $ways = [
        ['tile' => 'navy', 'path' => 'M19.333 42.667a8.667 8.667 0 0 1 17.334 0M37.333 22a4.667 4.667 0 0 1 0 9.333M40 35.333a8.667 8.667 0 0 1 4.667 7.334M32.667 26.667a4.667 4.667 0 1 1-9.334 0 4.667 4.667 0 0 1 9.334 0Z', 'title' => 'Volunteer at events', 'text' => 'Help run reunions, chapter meet-ups and family days. Two hours is enough.', 'cta' => 'Sign up to volunteer'],
        ['tile' => 'amber', 'path' => 'M24 30.667v6.666c0 2 3.6 4 8 4s8-2 8-4v-6.666M18.667 28 32 21.333 45.333 28 32 34.667 18.667 28Z', 'title' => 'Mentor a graduate', 'text' => 'Guide a recent graduate for three months — one hour a fortnight.', 'cta' => 'Become a mentor'],
        ['tile' => 'green', 'path' => 'M32 42.667s-9.333-5.867-9.333-13.334A5.333 5.333 0 0 1 32 25.867a5.333 5.333 0 0 1 9.333 3.466c0 7.467-9.333 13.334-9.333 13.334Z', 'title' => 'Give to the welfare fund', 'text' => 'Every taka goes to members’ families in need, and the fund is audited yearly.', 'cta' => 'Donate'],
    ];
@endphp
<section class="involved" id="involved" aria-labelledby="inv-title">
  <div class="wrap">
    <p class="label">Get involved</p>
    <h2 class="h48" id="inv-title">Three ways to give your time</h2>
    <div class="ways">
      @foreach ($ways as $way)
        <article>
          <span class="wtile {{ $way['tile'] }}"><svg class="icon" width="64" height="64" viewBox="0 0 64 64" stroke-width="1.5" aria-hidden="true"><path d="{{ $way['path'] }}"/></svg></span>
          <div><h3>{{ $way['title'] }}</h3><p>{{ $way['text'] }}</p></div>
          <a class="link" href="{{ route('contact') }}">{{ $way['cta'] }}<svg class="icon" width="20" height="20" aria-hidden="true"><use href="#i-arrow"/></svg></a>
        </article>
      @endforeach
    </div>
  </div>
</section>
