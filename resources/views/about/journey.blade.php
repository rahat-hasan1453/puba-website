{{-- Journey: Figma About › Journey (219:4513). The last milestone is the current one (amber). --}}
@php
    $milestones = [
        ['2019', 'Where it began', 'A handful of graduates start meeting regularly to stay connected after university.'],
        ['2021', 'Blood Support network', 'Members register as donors and emergency requests reach the right people, fast.'],
        ['2023', 'University chapters', 'Chapters form across campuses, bringing 40+ universities under one roof.'],
        ['2025', '3rd Grand Reunion', 'Members and families gather for our biggest reunion so far.'],
        ['2026', 'Going digital', 'Digital member cards, partner discounts and a brand-new website.'],
    ];
    $photos = [
        ['strip-1.webp', 'PUBA members on stage at the reunion'],
        ['strip-2.webp', 'Members seated at a PUBA gathering'],
        ['strip-3.webp', 'A PUBA programme at a family park in Dhaka'],
        ['strip-4.webp', 'Members in the audience at a PUBA event'],
    ];
@endphp

<section class="ap-journey" aria-labelledby="journey-title">
  <div class="wrap">
    <div class="ap-heading ap-center">
      <p class="eyebrow">Our Journey</p>
      <h2 id="journey-title">From a circle of friends to a nationwide network</h2>
    </div>

    <ol class="ap-timeline">
      @foreach ($milestones as [$year, $title, $text])
        <li @class(['ap-now' => $loop->last])>
          <p class="ap-year">{{ $year }}</p>
          <img class="ap-dot" src="{{ asset('images/about-page/'.($loop->last ? 'dot-accent.svg' : 'dot.svg')) }}" width="22" height="22" alt="">
          <div>
            <h3>{{ $title }}</h3>
            <p>{{ $text }}</p>
          </div>
        </li>
      @endforeach
    </ol>

    <div class="ap-photos">
      @foreach ($photos as [$file, $alt])
        <img src="{{ asset('images/about-page/'.$file) }}" width="353" height="240" alt="{{ $alt }}" loading="lazy">
      @endforeach
    </div>
  </div>
</section>
