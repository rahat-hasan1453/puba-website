{{-- Values: Figma 219:4493 --}}
@php
    $values = [
        'Respect' => 'Every member is equal — whatever their university, profession or background.',
        'Trust' => 'Verified members, transparent governance and reports anyone can read.',
        'Brotherhood' => 'We show up for each other — at celebrations and in emergencies alike.',
        'Service' => 'Our network exists to give back to society and to Bangladesh.',
    ];
@endphp

<section class="ab-values">
  <div class="wrap">
    <p class="eyebrow ab-gold">Values</p>
    <h2 class="ab-h48">What we stand for</h2>
    <ol class="ab-value-list">
      @foreach ($values as $title => $text)
        <li><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $title }}</h3><p>{{ $text }}</p></li>
      @endforeach
    </ol>
  </div>
</section>
