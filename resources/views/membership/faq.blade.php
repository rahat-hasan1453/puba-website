@php
    $faqs = [
        ['id' => 'faq-eligibility', 'q' => 'Who can become a member?', 'a' => 'Any graduate of a UGC-approved private university in Bangladesh. Final-year students can apply as Associates once their results are published.'],
        ['q' => 'How long does verification take?', 'a' => 'Up to 7 working days. The secretariat checks your certificate or transcript and lets you know by email and SMS as soon as you are approved.'],
        ['q' => 'Can I upgrade my plan later?', 'a' => 'Yes. You can change your plan from your member account at any time, and the new benefits apply from the day you switch.'],
        ['q' => 'How do I pay?', 'a' => 'Online, once your application is verified. Your digital member card is issued the moment the payment goes through.'],
        ['q' => 'What happens if I don’t renew?', 'a' => 'Your card becomes inactive and member prices pause, but your profile is kept. Renew whenever you are ready to pick up where you left off.'],
        ['q' => 'Who can see my details?', 'a' => 'Only verified members, and only what you choose to show in the directory. Donor phone numbers are shared only after the donor accepts a request.'],
    ];
    $img = fn ($file) => asset('images/membership-page/'.$file);
@endphp

{{-- FAQ: Figma Membership › FAQ (219:13454). Header and help card on the left, accordion on the right. --}}
<section class="mp-faq" id="faq" aria-labelledby="mp-faq-title">
  <div class="wrap mp-faq-in">
    <div class="mp-head">
      <p class="eyebrow">FAQ</p>
      <h2 id="mp-faq-title">Questions, answered</h2>
      <p>Everything you need to know before you apply.</p>
    </div>

    <div class="mp-questions">
      @foreach ($faqs as $faq)
        <details @if (isset($faq['id'])) id="{{ $faq['id'] }}" @endif @if ($loop->first) open @endif>
          <summary>{{ $faq['q'] }}<span class="mp-toggle"><img class="mp-plus" src="{{ $img('faq-plus.svg') }}" width="20" height="20" alt=""><img class="mp-minus" src="{{ $img('faq-minus.svg') }}" width="20" height="20" alt=""></span></summary>
          <p>{{ $faq['a'] }}</p>
        </details>
      @endforeach
    </div>

    <div class="mp-help">
      <span class="mp-tile mp-tile-light"><img src="{{ $img('help-chat.svg') }}" width="24" height="24" alt=""></span>
      <div>
        <h3>Still have a question?</h3>
        <p>The secretariat replies within one working day, Sunday to Thursday.</p>
      </div>
      <ul>
        <li><a href="mailto:info@pubabd.org"><img src="{{ $img('help-mail.svg') }}" width="18" height="18" alt="">info@pubabd.org</a></li>
        {{-- TODO: real secretariat phone number (Figma placeholder) --}}
        <li><a href="tel:+8801XXXXXXXXX"><img src="{{ $img('help-phone.svg') }}" width="18" height="18" alt="">+880 1XXX-XXXXXX</a></li>
      </ul>
      <a class="btn mp-btn-line" href="{{ route('contact') }}">Contact the secretariat</a>
    </div>
  </div>
</section>
