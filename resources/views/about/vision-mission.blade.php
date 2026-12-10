{{-- Vision band (219:4470) and Mission (219:4473) --}}
@php
    $mission = [
        ['icon' => 'icon-users.svg', 'tint' => '#eef2fa', 'title' => 'Connect', 'text' => 'Reunions, forums and a trusted directory keep graduates of every campus close.'],
        ['icon' => 'icon-heart.svg', 'tint' => '#e8f6ee', 'title' => 'Support', 'text' => 'Blood, welfare and emergency help for members and their families.'],
        ['icon' => 'icon-cap.svg', 'tint' => '#fff8e6', 'title' => 'Grow', 'text' => 'Careers, mentoring, training and scholarships for the next generation.'],
        ['icon' => 'icon-hand.svg', 'tint' => '#e8f6ee', 'title' => 'Serve', 'text' => 'Community initiatives and national development across Bangladesh.'],
    ];
@endphp

<section class="ap-vision" id="vision" aria-labelledby="vision-title">
  <div class="wrap">
    <p class="eyebrow" id="vision-title">Our Vision</p>
    <blockquote>“A Bangladesh where every private university graduate has a brotherhood to belong to — and a reason to give back.”</blockquote>
  </div>
</section>

<section class="wrap ap-mission" id="mission" aria-labelledby="mission-title">
  <div class="ap-heading">
    <p class="eyebrow">Our Mission</p>
    <h2 id="mission-title">Four things we do, every day</h2>
  </div>
  <ul class="ap-pillars">
    @foreach ($mission as $m)
      <li>
        <span class="ap-tile" style="background:{{ $m['tint'] }}"><img src="{{ asset('images/about-page/'.$m['icon']) }}" width="24" height="24" alt=""></span>
        <h3>{{ $m['title'] }}</h3>
        <p>{{ $m['text'] }}</p>
      </li>
    @endforeach
  </ul>
</section>
