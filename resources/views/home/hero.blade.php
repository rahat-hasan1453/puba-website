@php
    $stats = [
        ['stat-members', '2,000+', 'verified members'],
        ['stat-universities', '40+', 'private universities'],
        ['stat-donors', '500+', 'registered blood donors'],
        ['stat-programmes', '3', 'programmes, one purpose'],
    ];
@endphp

{{-- Hero (Figma 275:25288): photo with scrim, headline, next-event card, stats bar --}}
<section class="h-hero">
  <div class="h-hero-photo" aria-hidden="true"></div>

  <div class="wrap h-hero-in">
    <div class="h-copy">
      <p class="h-tag"><img src="{{ asset('images/home2/tag-dot.svg') }}" width="6" height="6" alt="">Private University Brothers Association</p>
      <h1><span class="l1">One brotherhood.</span> <span class="h-shine"><span class="l2">Every Private</span> <span class="l2">University.</span></span></h1>
      <p class="h-lead">A community built on mutual respect, trust and cooperation — connecting graduates of every private university for careers, welfare and service to society.</p>
      <div class="h-actions">
        <a class="btn btn-navy btn-ring" href="{{ route('membership') }}"><span class="btn-mark"><img src="{{ asset('images/home2/brand-mark.svg') }}" width="19.762" height="20" alt=""></span>Become a member</a>
        <a class="btn btn-glass btn-sq" href="#blood"><img src="{{ asset('images/home2/icon-drop.svg') }}" width="20" height="20" alt="">Find a blood donor</a>
      </div>
    </div>

    <aside class="h-side" aria-label="Next event">
      <div class="h-proof">
        <span class="h-avatars" aria-hidden="true">
          @foreach (range(1, 4) as $i)
            <img src="{{ asset("images/home2/avatar-$i.webp") }}" width="40" height="40" alt="">
          @endforeach
        </span>
        <span><b>Join 2,000+ graduates</b><small>from 40+ private universities</small></span>
      </div>

      <article class="h-event">
        <div class="h-date"><b>15</b>JAN</div>
        <p class="h-eyebrow">Next event</p>
        <h2>PUBA Winter Fest &amp; Cultural Evening 2027</h2>
        <ul class="h-meta">
          <li><img src="{{ asset('images/home2/icon-calendar.svg') }}" width="16" height="16" alt=""><time datetime="2027-01-15T09:00">Fri, 15 Jan · 9:00 AM – 10:00 PM</time></li>
          <li><img src="{{ asset('images/home2/icon-map-pin.svg') }}" width="16" height="16" alt="">Dhaka</li>
        </ul>
        <a class="btn btn-navy h-ticket" href="#events"><svg class="icon" width="20" height="20" viewBox="0 0 20 20" stroke-width="1.667" aria-hidden="true"><path d="M1.667 7.501a2.5 2.5 0 0 1 0 5v1.667c0 .92.746 1.667 1.666 1.667h13.334c.92 0 1.666-.747 1.666-1.667v-1.667a2.5 2.5 0 0 1 0-5V5.835c0-.92-.746-1.667-1.666-1.667H3.333c-.92 0-1.666.746-1.666 1.667V7.5ZM10.833 4.168v1.667M10.833 14.168v1.667M10.833 9.168v1.667"/></svg>Get your ticket</a>
      </article>
    </aside>
  </div>

  <div class="wrap">
    <ul class="h-stats">
      @foreach ($stats as [$icon, $value, $label])
        <li>
          <img data-draw src="{{ asset("images/home2/$icon.svg") }}" width="64" height="64" alt="">
          <span><b>{{ $value }}</b>{{ $label }}</span>
        </li>
      @endforeach
    </ul>
  </div>
</section>
