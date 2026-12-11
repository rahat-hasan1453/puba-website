{{-- Closing CTA band (Figma 224:21989), same band as Membership's; reuses its background and mark --}}
<section class="ev-closing" aria-labelledby="ev-close-title">
  <div class="wrap">
    <div class="ev-closing-in">
      <img class="bg" src="{{ asset('images/membership-page/cta-band.webp') }}" width="1600" height="740" alt="" loading="lazy">
      <div>
        <p class="eyebrow">Join today</p>
        <h2 id="ev-close-title">Ready to join 2,000+ graduates?</h2>
        <p class="copy">Apply in ten minutes. Your digital member card arrives the moment you’re verified.</p>
      </div>
      <div class="ev-row">
        <a class="btn btn-navy" href="{{ route('membership') }}"><img src="{{ asset('images/membership-page/puba-mark.svg') }}" width="20" height="20" alt="">Apply for membership</a>
        <a class="btn btn-glass" href="{{ route('contact') }}">Talk to us</a>
      </div>
    </div>
  </div>
</section>
