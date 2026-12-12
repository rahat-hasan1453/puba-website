{{-- Breadcrumb, heading, blood hotline, then the message form beside a reunion photo --}}
<section class="c-top">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M6 4l4 4-4 4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#6F7A8C"/></svg><span aria-current="page">Contact</span></nav>
    <div class="c-head">
      <div>
        <h1 class="h64">Let’s talk</h1>
        <p class="lede">Questions about membership, events or partnerships? Write to the secretariat — or call the hotline if someone needs blood now.</p>
      </div>
      <a class="sos" href="tel:+8801XXXXXXXXX"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 2.5s5 5.417 5 9.167a5 5 0 0 1-10 0C5 7.917 10 2.5 10 2.5Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#B91C1C"/></svg><span>Need blood urgently?<b>24/7 hotline · +880 1XXX-XXXXXX</b></span></a>
    </div>
    <div class="c-row">
      @include('contact.form')
      <figure class="c-photo">
        <img src="{{ asset('images/contact/grand-reunion.webp') }}" width="1280" height="960" alt="Group photo of PUBA members at the 3rd Grand Reunion">
        <figcaption><svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M8 2l1.2 3.467 3.467 1.2L9.2 7.867 8 11.333 6.8 7.867 3.333 6.667 6.8 5.467 8 2Z" stroke-linecap="round" stroke-linejoin="round" stroke="#fff"/></svg>3rd Grand Reunion · 2025</figcaption>
      </figure>
    </div>
  </div>
</section>
