{{-- Mission: Figma 219:4473 --}}
@php
    $mission = [
        ['icon' => 'icon-users.svg', 'tile' => '#eef2fa', 'title' => 'Connect', 'text' => 'Reunions, forums and a trusted directory keep graduates of every campus close.'],
        ['icon' => 'icon-heart.svg', 'tile' => '#e8f6ee', 'title' => 'Support', 'text' => 'Blood, welfare and emergency help for members and their families.'],
        ['icon' => 'icon-cap.svg', 'tile' => '#fff8e6', 'title' => 'Grow', 'text' => 'Careers, mentoring, training and scholarships for the next generation.'],
        ['icon' => 'icon-hand.svg', 'tile' => '#e8f6ee', 'title' => 'Serve', 'text' => 'Community initiatives and national development across Bangladesh.'],
    ];
@endphp

<section class="ab-mission">
  <div class="wrap">
    <p class="eyebrow ab-gold">Our mission</p>
    <h2 class="ab-h48">Four things we do, every day</h2>
    <div class="ab-four">
      @foreach ($mission as $item)
        <div>
          <span class="ab-tile" style="background:{{ $item['tile'] }}"><img src="{{ asset('images/about-page/'.$item['icon']) }}" width="24" height="24" alt=""></span>
          <h3>{{ $item['title'] }}</h3>
          <p>{{ $item['text'] }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>
