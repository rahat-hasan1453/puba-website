{{-- Mission: Figma 219:4473 --}}
@php
    $mission = [
        ['icon' => 'mission-connect.svg', 'title' => 'Connect', 'text' => 'Reunions, forums and a trusted directory keep graduates of every campus close.'],
        ['icon' => 'mission-support.svg', 'title' => 'Support', 'text' => 'Blood, welfare and emergency help for members and their families.'],
        ['icon' => 'mission-grow.svg', 'title' => 'Grow', 'text' => 'Careers, mentoring, training and scholarships for the next generation.'],
        ['icon' => 'mission-serve.svg', 'title' => 'Serve', 'text' => 'Community initiatives and national development across Bangladesh.'],
    ];
@endphp

<section class="ab-mission">
  <div class="wrap">
    <p class="eyebrow ab-gold">Our mission</p>
    <h2 class="ab-h48">Four things we do, every day</h2>
    <div class="ab-four">
      @foreach ($mission as $item)
        <div data-draw-card>
          <img class="ab-micon" data-draw src="{{ asset('images/about-page/'.$item['icon']) }}" width="200" height="80" alt="">
          <h3>{{ $item['title'] }}</h3>
          <p>{{ $item['text'] }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>
