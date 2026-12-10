@php
    $benefits = [
        ['icon' => 'benefit-cap.svg', 'title' => 'Career forums', 'text' => 'Mentoring, job referrals and talks by members in 20+ industries.'],
        ['icon' => 'benefit-users.svg', 'title' => 'Member directory', 'text' => 'Find classmates and professionals by university, city or field.'],
        ['icon' => 'benefit-hand.svg', 'title' => 'Welfare fund', 'text' => 'Emergency support for members and their families when it matters.'],
        ['icon' => 'benefit-card.svg', 'title' => 'Digital card & offers', 'text' => 'Partner discounts on healthcare, travel and learning.'],
    ];
    $img = fn ($file) => asset('images/membership-page/'.$file);
@endphp

{{-- Benefits: Figma Membership › Benefits (219:13311). Two feature cards, then four small ones. --}}
<section class="mp-benefits" id="benefits" aria-labelledby="mp-benefits-title">
  <div class="wrap">
    <div class="mp-head">
      <p class="eyebrow">Member Benefit</p>
      <h2 id="mp-benefits-title">Everything your membership unlocks</h2>
      <p>Six benefits, one card. Every benefit is available from day one of your membership.</p>
    </div>

    <div class="mp-feature-row">
      <article class="mp-feature mp-reunions">
        <img class="mp-feature-bg" src="{{ $img('reunions.webp') }}" width="1280" height="960" alt="PUBA members together at a reunion dinner" loading="lazy">
        <p class="mp-tag mp-tag-navy">Brotherhood</p>
        <div>
          <h3>Reunions &amp; family events</h3>
          <p>Grand reunions, chapter meet-ups, iftar mahfils and family days — at member prices.</p>
        </div>
      </article>

      <article class="mp-feature mp-blood">
        <img class="mp-feature-bg" src="{{ $img('blood-network.webp') }}" width="3180" height="2120" alt="" loading="lazy">
        <div class="mp-feature-top">
          <span class="mp-tile mp-tile-lg"><img src="{{ $img('benefit-drop.svg') }}" width="32" height="32" alt=""></span>
          <p class="mp-tag mp-tag-glass"><img src="{{ $img('tag-dot.svg') }}" width="6" height="6" alt="">24/7</p>
        </div>
        <div>
          <p class="mp-big">500+</p>
          <h3>Priority access to the blood network</h3>
          <p>Verified donors by group and district, and a hotline that answers at 3 AM.</p>
        </div>
      </article>
    </div>

    <ul class="mp-benefit-grid">
      @foreach ($benefits as $benefit)
        <li>
          <span class="mp-tile"><img src="{{ $img($benefit['icon']) }}" width="24" height="24" alt=""></span>
          <h3>{{ $benefit['title'] }}</h3>
          <p>{{ $benefit['text'] }}</p>
        </li>
      @endforeach
    </ul>
  </div>
</section>
