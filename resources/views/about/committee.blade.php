{{--
  Executive committee: Figma 219:4554. Names and roles follow the homepage committee
  (Hasan Md. Yousuf is General Secretary, Abduj Zawad Organising Secretary).
--}}
@php
    $committee = [
        ['name' => 'Mehedi Hasan', 'role' => 'President', 'photo' => 'person-mehedi-hasan.webp'],
        ['name' => 'Name Surname', 'role' => 'Vice President'],
        ['name' => 'Hasan Md. Yousuf', 'role' => 'General Secretary', 'photo' => 'person-hasan-yousuf.webp'],
        ['name' => 'Name Surname', 'role' => 'Joint Secretary'],
        ['name' => 'Name Surname', 'role' => 'Treasurer'],
        ['name' => 'Abduj Zawad', 'role' => 'Organising Secretary', 'photo' => 'person-abduj-zawad.webp'],
        ['name' => 'Name Surname', 'role' => 'Welfare Secretary'],
        ['name' => 'Name Surname', 'role' => 'Education Secretary'],
    ];
    $initials = fn ($name) => collect(explode(' ', $name))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('');
@endphp

<section class="ab-committee" id="committee">
  <div class="wrap">
    <div class="ab-sec-head">
      <div><p class="eyebrow ab-gold">Leadership</p><h2>The 2025–27 executive committee</h2></div>
      <a class="btn ab-btn-line" href="#">View full committee</a>
    </div>
    <ul class="ab-portraits">
      @foreach ($committee as $person)
        <li>
          @isset($person['photo'])
            <img src="{{ asset('images/about-page/'.$person['photo']) }}" alt="" loading="lazy">
          @else
            <div class="ab-ph" aria-hidden="true">{{ $initials($person['name']) }}</div>
          @endisset
          <b>{{ $person['name'] }}</b><span>{{ $person['role'] }}</span>
        </li>
      @endforeach
    </ul>
  </div>
</section>
