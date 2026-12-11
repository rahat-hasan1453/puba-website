@php
    $ways = [
        ['icon' => 'volunteer', 'title' => 'Volunteer at events', 'text' => 'Help run reunions, chapter meet-ups and family days. Two hours is enough.', 'cta' => 'Sign up to volunteer'],
        ['icon' => 'mentor', 'title' => 'Mentor a graduate', 'text' => 'Guide a recent graduate for three months — one hour a fortnight.', 'cta' => 'Become a mentor'],
        ['icon' => 'give', 'title' => 'Give to the welfare fund', 'text' => 'Every taka goes to members’ families in need, and the fund is audited yearly.', 'cta' => 'Donate'],
    ];
@endphp
<section class="involved" id="involved" aria-labelledby="inv-title">
  <div class="wrap">
    <p class="eyebrow">Get Involved</p>
    <h2 class="h48" id="inv-title">Three ways to give your time</h2>
    <div class="ways">
      @foreach ($ways as $way)
        <article data-draw>
          @include('programmes.icon-'.$way['icon'])
          <div><h3>{{ $way['title'] }}</h3><p>{{ $way['text'] }}</p></div>
          <a class="link" href="{{ route('contact') }}">{{ $way['cta'] }}<svg class="icon" width="20" height="20" aria-hidden="true"><use href="#i-arrow"/></svg></a>
        </article>
      @endforeach
    </div>
  </div>
</section>
