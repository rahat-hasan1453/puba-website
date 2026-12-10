{{--
  Executive committee: Figma About › Executive committee (219:4554).
  Names other than the President are still "Name Surname" in Figma; members without a
  photo get the initials placeholder.
--}}
@php
    $committee = [
        ['name' => 'Mehedi Hasan', 'role' => 'President', 'photo' => 'portrait-1.webp'],
        ['name' => 'Name Surname', 'role' => 'Vice President', 'photo' => 'portrait-2.webp'],
        ['name' => 'Name Surname', 'role' => 'General Secretary', 'photo' => 'portrait-3.webp'],
        ['name' => 'Name Surname', 'role' => 'Joint Secretary'],
        ['name' => 'Name Surname', 'role' => 'Treasurer'],
        ['name' => 'Name Surname', 'role' => 'Organising Secretary'],
        ['name' => 'Name Surname', 'role' => 'Welfare Secretary'],
        ['name' => 'Name Surname', 'role' => 'Education Secretary'],
    ];
    $initials = fn (string $name) => collect(explode(' ', $name))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('');
@endphp

<section class="wrap ap-committee" id="leadership" aria-labelledby="leadership-title">
  <div class="ap-head-row">
    <div class="ap-heading ap-tight">
      <p class="label">04 — Leadership</p>
      <h2 id="leadership-title">The 2025–27 executive committee</h2>
    </div>
    <a class="btn ap-btn-line" href="#">View full committee</a>
  </div>

  <ul class="ap-people">
    @foreach ($committee as $p)
      <li>
        @isset($p['photo'])
          <img class="ap-portrait" src="{{ asset('images/about-page/'.$p['photo']) }}" width="347" height="400" alt="" loading="lazy">
        @else
          <div class="ap-portrait ap-initials" aria-hidden="true">{{ $initials($p['name']) }}</div>
        @endisset
        <h3>{{ $p['name'] }}</h3>
        <p>{{ $p['role'] }}</p>
      </li>
    @endforeach
  </ul>
</section>
