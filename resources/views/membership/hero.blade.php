@php
    $trust = [
        ['icon' => 'hero-shield.svg', 'label' => 'Verified members only'],
        ['icon' => 'hero-clock.svg', 'label' => 'Approval in 7 days'],
        ['icon' => 'hero-card.svg', 'label' => 'Digital member card'],
    ];
    $stats = [
        ['value' => '2,000+', 'label' => 'members across Bangladesh'],
        ['value' => '40+', 'label' => 'private universities'],
        ['value' => '500+', 'label' => 'verified blood donors'],
        ['value' => '40+', 'label' => 'events a year'],
    ];
    $img = fn ($file) => asset('images/membership-page/'.$file);
@endphp

{{-- Hero: Figma Membership › Hero (219:13251). Starts under the dark header; stats strip at the bottom. --}}
<section class="mp-hero" aria-labelledby="mp-hero-title">
  <div class="wrap">
    <div class="mp-hero-in">
      <div class="mp-hero-copy">
        <nav aria-label="Breadcrumb">
          <ol class="mp-crumbs">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li aria-current="page"><img src="{{ $img('icon-chevron-right.svg') }}" width="16" height="16" alt="">Membership</li>
          </ol>
        </nav>
        <p class="mp-tag mp-tag-glass"><img src="{{ $img('tag-dot.svg') }}" width="6" height="6" alt="">Applications open · 2027 intake</p>
        <h1 id="mp-hero-title" class="mp-headline"><span>Belong to the brotherhood.</span> <span class="mp-amber">Membership that gives back.</span></h1>
        <p class="mp-hero-lead">One membership connects you with 2,000+ graduates from 40+ private universities — and puts reunions, career forums, the blood network and the welfare fund within reach.</p>
        <div class="mp-actions">
          <a class="btn btn-navy" href="#how-to-join"><img src="{{ $img('puba-mark.svg') }}" width="19.7617" height="20.0003" alt="">Apply for membership</a>
          {{-- TODO: no plans section exists yet --}}
          <a class="btn btn-glass" href="#"><img src="{{ $img('icon-arrow-down.svg') }}" width="20" height="20" alt="">Compare plans</a>
        </div>
        <ul class="mp-trust">
          @foreach ($trust as $item)
            <li><img src="{{ $img($item['icon']) }}" width="18" height="18" alt="">{{ $item['label'] }}</li>
          @endforeach
        </ul>
      </div>

      <div class="mp-visual">
        <div class="mp-card"><img src="{{ $img('member-card.webp') }}" width="1672" height="1500" alt="Front and back of a PUBA digital member card, with the member’s photo and a QR code for verification"></div>
        <div class="mp-chip mp-chip-qr">
          <span><img src="{{ $img('chip-qr.svg') }}" width="18" height="18" alt=""></span>
          <p>Verified by QR<small>Scan to confirm membership</small></p>
        </div>
        <div class="mp-chip mp-chip-cal">
          <span><img src="{{ $img('chip-cal.svg') }}" width="18" height="18" alt=""></span>
          <p>Valid until Dec 2027<small>Renews automatically</small></p>
        </div>
      </div>
    </div>

    <dl class="mp-stats">
      @foreach ($stats as $stat)
        <div><dt>{{ $stat['label'] }}</dt><dd>{{ $stat['value'] }}</dd></div>
      @endforeach
    </dl>
  </div>
</section>

@push('scripts')
<script>
  // Member card: tilts and drifts toward the pointer while the mouse is over it, then settles back
  (() => {
    const visual = document.querySelector('.mp-visual');
    const card = visual?.querySelector('.mp-card');
    if (!card || matchMedia('(prefers-reduced-motion:reduce)').matches) return;
    const set = (rx, ry, tx, ty) => {
      card.style.setProperty('--rx', rx + 'deg');
      card.style.setProperty('--ry', ry + 'deg');
      card.style.setProperty('--tx', tx + 'px');
      card.style.setProperty('--ty', ty + 'px');
    };
    visual.addEventListener('pointermove', (e) => {
      if (e.pointerType !== 'mouse') return;
      const r = visual.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width - 0.5;   // -0.5 … 0.5
      const y = (e.clientY - r.top) / r.height - 0.5;
      card.classList.add('moving');
      set((-y * 14).toFixed(2), (x * 18).toFixed(2), (x * 24).toFixed(1), (y * 18).toFixed(1));
    });
    visual.addEventListener('pointerleave', () => {
      card.classList.remove('moving');
      set(0, 0, 0, 0);
    });
  })();
</script>
@endpush
