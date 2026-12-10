{{-- Intro: Figma Contact v3 › Contact (219:4938). Breadcrumb, heading, blood hotline, then the form beside a photo. --}}
<section class="cp-intro" aria-labelledby="contact-title">
  <div class="wrap">
    <nav class="cp-crumbs" aria-label="Breadcrumb">
      <ol>
        <li><a href="{{ route('home') }}">Home</a></li>
        <li aria-hidden="true"><img src="{{ asset('images/contact-page/icon-chevron-right.svg') }}" width="16" height="16" alt=""></li>
        <li aria-current="page">Contact</li>
      </ol>
    </nav>

    <div class="cp-top">
      <div class="cp-title">
        <h1 id="contact-title">Let’s talk</h1>
        <p>Questions about membership, events or partnerships? Write to the secretariat — or call the hotline if someone needs blood now.</p>
      </div>
      <a class="cp-hotline" href="{{ $tel($contact['hotline']) }}">
        <img src="{{ asset('images/contact-page/icon-drop-hero.svg') }}" width="20" height="20" alt="">
        <span>
          <span class="cp-hotline-q">Need blood urgently?</span>
          <span class="cp-hotline-n">24/7 hotline · {{ $contact['hotline'] }}</span>
        </span>
      </a>
    </div>

    <div class="cp-row">
      @include('contact.form')

      <figure class="cp-photo">
        <img src="{{ asset('images/contact-page/feature-photo.webp') }}" width="1280" height="960" alt="Group photo of PUBA members">
        <figcaption class="cp-glass"><img src="{{ asset('images/contact-page/icon-sparkle.svg') }}" width="16" height="16" alt="">3rd Grand Reunion · 2025</figcaption>
      </figure>
    </div>
  </div>
</section>
