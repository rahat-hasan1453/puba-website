{{-- Journey: Figma 219:4513 --}}
@php
    $milestones = [
        ['year' => '2019', 'title' => 'Where it began', 'text' => 'A handful of graduates start meeting regularly to stay connected after university.'],
        ['year' => '2021', 'title' => 'Blood Support network', 'text' => 'Members register as donors and emergency requests reach the right people, fast.'],
        ['year' => '2023', 'title' => 'University chapters', 'text' => 'Chapters form across campuses, bringing 40+ universities under one roof.'],
        ['year' => '2025', 'title' => '3rd Grand Reunion', 'text' => 'Members and families gather for our biggest reunion so far.'],
        ['year' => '2026', 'title' => 'Going digital', 'text' => 'Digital member cards, partner discounts and a brand-new website.', 'now' => true],
    ];
    $photos = [
        'home/event-career.webp' => 'Members on stage with the 3rd Reunion podium',
        'about-page/journey-seminar.webp' => 'Members seated at a PUBA seminar',
        'about-page/journey-family-park.webp' => 'A PUBA event at Tamanna World Family Park, Dhaka',
        'about-page/journey-speaker.webp' => 'Members listening to a speaker',
    ];
@endphp

<section class="ab-journey">
  <div class="wrap">
    <p class="eyebrow">Our Journey</p>
    <h2>From a circle of friends to a nationwide network</h2>
    <ol class="ab-timeline">
      @foreach ($milestones as $m)
        <li @class(['now' => $m['now'] ?? false])>
          <b>{{ $m['year'] }}</b>
          <img class="ab-dot" src="{{ asset('images/about-page/'.(($m['now'] ?? false) ? 'timeline-dot-now.svg' : 'timeline-dot.svg')) }}" width="22" height="22" alt="">
          <h3>{{ $m['title'] }}</h3>
          <p>{{ $m['text'] }}</p>
        </li>
      @endforeach
    </ol>
    <div class="ab-photo-row">
      @foreach ($photos as $src => $alt)
        <img src="{{ asset('images/'.$src) }}" alt="{{ $alt }}" loading="lazy">
      @endforeach
    </div>
  </div>
</section>
