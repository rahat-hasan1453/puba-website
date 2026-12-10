{{-- Values: Figma About › Values (219:4493) --}}
@php
    $values = [
        'Respect' => 'Every member is equal — whatever their university, profession or background.',
        'Trust' => 'Verified members, transparent governance and reports anyone can read.',
        'Brotherhood' => 'We show up for each other — at celebrations and in emergencies alike.',
        'Service' => 'Our network exists to give back to society and to Bangladesh.',
    ];
@endphp

<section class="wrap ap-values" id="values" aria-labelledby="values-title">
  <div class="ap-heading">
    <p class="label">04 — Values</p>
    <h2 id="values-title">What we stand for</h2>
  </div>
  <ol class="ap-value-list">
    @foreach ($values as $title => $text)
      <li>
        <span class="ap-num" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
        <h3>{{ $title }}</h3>
        <p>{{ $text }}</p>
      </li>
    @endforeach
  </ol>
</section>
