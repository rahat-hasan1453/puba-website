@php
    $programmes = [
        [
            'tone' => 'navy', 'icon' => 'programme-brotherhood.svg', 'w' => 239, 'h' => 96,
            'title' => 'Brotherhood & communication',
            'copy' => 'Reunions, family days and a trusted directory that keep graduates close — long after convocation.',
            'items' => ['Grand reunions', 'Family days & iftar', 'Member directory'],
            'arrow' => 'arrow-navy.svg',
        ],
        [
            'tone' => 'amber', 'icon' => 'programme-education-group.svg', 'w' => 200.488, 'h' => 71,
            'title' => 'Education & professional development',
            'copy' => 'Forums, mentoring and scholarships that help members grow — and help students start.',
            'items' => ['Professional forums', 'One-to-one mentoring', 'Scholarships'],
            'arrow' => 'arrow-amber-700.svg',
        ],
        [
            'tone' => 'green', 'icon' => 'programme-welfare.svg', 'w' => 239, 'h' => 96,
            'title' => 'Welfare & national development',
            'copy' => 'Blood support, the welfare fund and community service wherever it is needed.',
            'items' => ['Blood donor network', 'Welfare fund', 'Disaster relief'],
            'arrow' => 'arrow-green.svg',
        ],
    ];
@endphp

{{-- Programmes (Figma 275:25467) --}}
<section class="h-progs" id="programmes">
  <div class="wrap">
    <div class="h-head">
      <div>
        <p class="eyebrow">What we do</p>
        <h2>Three programmes, one purpose</h2>
        <p>Every PUBA initiative belongs to one of three programmes — each with its own colour, volunteers and impact.</p>
      </div>
      <a class="h-link h-ghost" href="{{ route('programmes') }}">Explore programmes<img src="{{ asset('images/home2/arrow-link-20.svg') }}" width="20" height="20" alt=""></a>
    </div>

    <div class="h-prog-grid">
      @foreach ($programmes as $p)
        <article class="h-prog h-prog-{{ $p['tone'] }}">
          <div class="h-band"><span class="h-prog-icon"><img data-draw data-fly="{{ $p['tone'] }}" src="{{ asset('images/home2/'.$p['icon']) }}" width="{{ $p['w'] }}" height="{{ $p['h'] }}" alt=""></span></div>
          <div class="h-prog-body">
            <h3>{{ $p['title'] }}</h3>
            <p>{{ $p['copy'] }}</p>
            <ul>
              @foreach ($p['items'] as $item)
                <li>{{ $item }}</li>
              @endforeach
            </ul>
            <a class="h-link" href="{{ route('programmes') }}">Explore programme<img src="{{ asset('images/home2/'.$p['arrow']) }}" width="18" height="18" alt=""></a>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>
