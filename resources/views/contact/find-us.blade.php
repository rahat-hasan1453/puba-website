{{-- The PUBA secretariat: Figma Contact v3 › Find us (219:4985). Map illustration with the address card over it. --}}
<section class="cp-find" aria-labelledby="find-title">
  <div class="wrap">
    <div class="cp-find-head">
      <div class="cp-heading">
        <p class="eyebrow">Find us</p>
        <h2 class="cp-h2" id="find-title">The PUBA secretariat</h2>
      </div>
      <p>Visits by appointment — message us first so someone is there to welcome you.</p>
    </div>

    <div class="cp-map">
      {{-- Decorative: a 1448×600 illustration, cropped (not scaled) on narrower screens --}}
      <div class="cp-map-art" aria-hidden="true">
        <div class="cp-map-stage">
          <img class="cp-map-img" src="{{ asset('images/contact-page/map.svg') }}" width="1448" height="600" alt="">
          <img class="cp-pulse" src="{{ asset('images/contact-page/pulse.svg') }}" width="120" height="120" alt="">
          <span class="cp-pin"><img src="{{ asset('images/contact-page/icon-pin-white.svg') }}" width="24" height="24" alt=""></span>
          <span class="cp-pin-label">PUBA Secretariat</span>
        </div>
      </div>

      <div class="cp-office">
        <h3>PUBA Secretariat</h3>
        <ul>
          <li>
            <span class="cp-tile-sm"><img src="{{ asset('images/contact-page/icon-pin.svg') }}" width="18" height="18" alt=""></span>
            <address>House XX, Road XX, Dhanmondi<small>Dhaka 1205, Bangladesh</small></address>
          </li>
          <li>
            <span class="cp-tile-sm"><img src="{{ asset('images/contact-page/icon-clock.svg') }}" width="18" height="18" alt=""></span>
            <p>Sat – Thu · 10:00 AM – 6:00 PM<small>Closed on Fridays &amp; public holidays</small></p>
          </li>
          <li>
            <span class="cp-tile-sm"><img src="{{ asset('images/contact-page/icon-phone.svg') }}" width="18" height="18" alt=""></span>
            <p><a href="{{ $tel($contact['phone']) }}">{{ $contact['phone'] }}</a><small><a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></small></p>
          </li>
        </ul>
        <div class="cp-actions">
          {{-- TODO: no real address yet, so "Get directions" has nowhere to point --}}
          <a class="btn btn-navy cp-directions" href="#"><img src="{{ asset('images/contact-page/puba-mark.svg') }}" width="23.714" height="24.0004" alt="">Get directions</a>
          <a class="btn cp-btn-line" href="#send-message">Book a visit</a>
        </div>
      </div>
    </div>
  </div>
</section>
