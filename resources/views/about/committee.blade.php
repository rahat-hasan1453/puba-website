{{--
  Executive committee: Figma About › Executive committee (219:4554).
  Names, roles and education of the three members with photos match the homepage
  committee section (home/committee.blade.php). The other roles are still
  "Name Surname" in Figma, so they keep the initials placeholder until we have them.
--}}
@php
    $committee = [
        ['name' => 'Mehedi Hasan', 'role' => 'President', 'photo' => 'portrait-1.webp',
         'education' => ['BBA, MBA, Stamford University']],
        ['name' => 'Hasan Md. Yousuf', 'role' => 'General Secretary', 'photo' => 'portrait-2.webp',
         'education' => ['BSc in Textile Engineering, AUST', 'MBA, MIU']],
        ['name' => 'Abduj Zawad', 'role' => 'Organising Secretary', 'photo' => 'portrait-3.webp',
         'education' => ['BSc in CSE, AIUB']],
        ['name' => 'Name Surname', 'role' => 'Vice President'],
        ['name' => 'Name Surname', 'role' => 'Joint Secretary'],
        ['name' => 'Name Surname', 'role' => 'Treasurer'],
        ['name' => 'Name Surname', 'role' => 'Welfare Secretary'],
        ['name' => 'Name Surname', 'role' => 'Education Secretary'],
    ];
    $initials = fn (string $name) => collect(explode(' ', $name))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('');
@endphp

<section class="wrap ap-committee" id="leadership" aria-labelledby="leadership-title">
  <div class="ap-head-row">
    <div class="ap-heading ap-tight">
      <p class="eyebrow">Leadership</p>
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
        <p class="ap-role">{{ $p['role'] }}</p>
        @isset($p['education'])
          <p class="ap-edu">
            @foreach ($p['education'] as $line)
              {{ $line }}@unless ($loop->last)<br>@endunless
            @endforeach
          </p>
        @endisset
      </li>
    @endforeach
  </ul>
</section>
