{{-- About: Figma PUBA-Website › Homepage v1 › Frame 112 (218:3852) --}}
@php
    $quick = [
        // glow = blurred vector position (gx, gy) in the card; pic = image box and crop from Figma
        ['href' => route('home').'#blood', 'title' => 'Blood bank', 'text' => 'Search donors, post an emergency',
         'img' => 'quick-blood.png', 'glow' => 'glow-blood.svg', 'gx' => '22px', 'gy' => '28px', 'glowFirst' => true,
         'pic' => '--il:-8.51%;--it:-8.51%;--iw:117.03%;--ih:117.03%'],
        ['href' => route('membership'), 'title' => 'Digital member card', 'text' => 'Your card with QR, on your phone',
         'img' => 'quick-card.png', 'glow' => 'glow-card.svg', 'gx' => '52px', 'gy' => '51px', 'glowFirst' => false, 'flip' => true,
         'pic' => '--pw:88px;--il:-14.69%;--it:-13.16%;--iw:129.38%;--ih:126.32%'],
        ['href' => route('membership'), 'title' => 'Member benefits', 'text' => 'Discounts at partner hospitals and shops',
         'img' => 'quick-benefits.png', 'glow' => 'glow-benefits.svg', 'gx' => '28px', 'gy' => '28px', 'glowFirst' => true,
         'pic' => '--il:-14.69%;--it:-14.69%;--iw:129.37%;--ih:129.37%'],
        ['href' => route('programmes'), 'title' => 'Professional forums', 'text' => 'Engineers, lawyers, business and more',
         'img' => 'quick-forums.png', 'glow' => 'glow-forums.svg', 'gx' => '34px', 'gy' => '28px', 'glowFirst' => true,
         'pic' => '--pw:107px;--il:-17.72%;--it:-17.72%;--iw:135.45%;--ih:135.45%'],
    ];
@endphp

<section class="wrap about" id="about" aria-labelledby="about-title">
  <dl class="stats">
    <div><dt>Members</dt><dd>2,000+</dd></div>
    <div><dt>Universities</dt><dd>40+</dd></div>
    <div><dt>Blood donors</dt><dd>500+</dd></div>
  </dl>

  <div class="about-row">
    <div class="about-intro">
      <p class="eyebrow">About PUBA</p>
      <h2 id="about-title">Our Universities differ.<br>Our identity is one</h2>
      <div class="about-brand">
        <hr>
        <div>
          <img src="{{ asset('images/about/brand-mark.svg') }}" width="55.3316" height="56" alt="">
          <p>A non-political, non-profit brotherhood of private university graduates, serving members and society for a better Bangladesh.</p>
        </div>
      </div>
    </div>

    <div class="about-main">
      <p class="statement">At PUBA, we are a united and trusted brotherhood of private university graduates. Built on mutual respect, trust and cooperation, we connect graduates of every private university, stand by members and their families in times of need, and serve society for a better Bangladesh — non-political, non-profit and accountable.</p>
      <div class="vm">
        <div class="vision">
          <h3>Vision</h3>
          <p>A united and trusted brotherhood of private university graduates, contributing to a better Bangladesh</p>
        </div>
        <div class="mission">
          <h3>Mission</h3>
          <ul>
            <li>Keep graduates connected long after convocation</li>
            <li>Help members grow in education and careers</li>
            <li>Stand by members and families in time of need</li>
            <li>Serve society and speak for students’ rights</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <div class="quick">
    @foreach ($quick as $q)
      @php $glow = '<img class="glow" src="'.asset('images/about/'.$q['glow']).'" width="84.2569" height="88.4398" alt="" style="--gx:'.$q['gx'].';--gy:'.$q['gy'].'">'; @endphp
      <a href="{{ $q['href'] }}">
        <div class="top-row">
          @if ($q['glowFirst']) {!! $glow !!} @endif
          <span @class(['pic', 'flip' => $q['flip'] ?? false]) style="{{ $q['pic'] }}"><img src="{{ asset('images/about/'.$q['img']) }}" alt=""></span>
          @unless ($q['glowFirst']) {!! $glow !!} @endunless
          <img class="arrow" src="{{ asset('images/about/arrow.svg') }}" width="24" height="24" alt="">
        </div>
        <div class="txt"><b>{{ $q['title'] }}</b><span>{{ $q['text'] }}</span></div>
      </a>
    @endforeach
  </div>
</section>
