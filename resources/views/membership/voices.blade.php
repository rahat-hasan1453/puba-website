@php
    // TODO: real member names. Figma still has the "Name Surname" placeholder on all three.
    $voices = [
        ['tag' => 'Blood network', 'tone' => 'red', 'quote' => 'Through PUBA I found a donor for my father within an hour. I give blood every four months now — it’s the least I can do.', 'avatar' => 'avatar-1.webp', 'name' => 'Name Surname', 'meta' => 'BRAC University · Member since 2022'],
        ['tag' => 'Career forums', 'tone' => 'amber', 'quote' => 'The mentoring circle helped me move from engineering into product. Half my team today are people I met at PUBA events.', 'avatar' => 'avatar-2.webp', 'name' => 'Name Surname', 'meta' => 'North South University · Member since 2021'],
        ['tag' => 'Family day', 'tone' => 'navy', 'quote' => 'My kids look forward to family day all year. It feels like a reunion of every campus at once.', 'avatar' => 'avatar-3.webp', 'name' => 'Name Surname', 'meta' => 'East West University · Member since 2023'],
    ];
    $img = fn ($file) => asset('images/membership-page/'.$file);
@endphp

{{-- Member voices: Figma Membership › Member voices (219:13421). Three testimonial cards. --}}
<section class="mp-voices" aria-labelledby="mp-voices-title">
  <div class="wrap">
    <div class="mp-head-row">
      <div class="mp-head">
        <p class="eyebrow">Member voices</p>
        <h2 id="mp-voices-title">Why graduates join PUBA</h2>
      </div>
      {{-- TODO: no member stories page yet --}}
      <a class="link mp-link" href="#">More member stories<img class="icon" src="{{ $img('icon-arrow-right.svg') }}" width="20" height="20" alt=""></a>
    </div>

    <div class="mp-quotes">
      @foreach ($voices as $voice)
        <figure class="mp-quote">
          <div>
            <p class="mp-tag mp-tag-{{ $voice['tone'] }}">{{ $voice['tag'] }}</p>
            <blockquote><p>“{{ $voice['quote'] }}”</p></blockquote>
          </div>
          <figcaption>
            <img src="{{ $img($voice['avatar']) }}" width="48" height="48" alt="" loading="lazy">
            <span><b>{{ $voice['name'] }}</b>{{ $voice['meta'] }}</span>
          </figcaption>
        </figure>
      @endforeach
    </div>
  </div>
</section>
