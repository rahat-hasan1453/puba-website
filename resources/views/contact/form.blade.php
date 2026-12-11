@php
    $topics = ['general' => 'General', 'membership' => 'Membership', 'events' => 'Events', 'blood' => 'Blood support', 'partnerships' => 'Partnerships', 'media' => 'Media'];
    $universities = ['BRAC University', 'North South University', 'East West University', 'Independent University, Bangladesh', 'American International University-Bangladesh', 'United International University', 'Daffodil International University', 'Stamford University Bangladesh', 'Other'];
@endphp

{{-- Front-end only for now: contact.form-script validates and stops the submit. TODO: post to a secretariat form handler. --}}
<form class="msg" action="#" method="post" novalidate>
  @csrf
  <h2>Send us a message</h2>
  <p class="note">Fields marked * are required.</p>
  <div class="fields">
    <fieldset class="topic"><legend>What’s it about?</legend>
      <div class="chips">
        @foreach ($topics as $value => $label)
          <label><input type="radio" name="topic" value="{{ $value }}" @checked($value === 'membership')>{{ $label }}</label>
        @endforeach
      </div>
    </fieldset>
    <div class="pair">
      <div class="field"><label for="f-name">Full name <i>*</i></label><input id="f-name" name="name" autocomplete="name" placeholder="Rahim Uddin" required></div>
      <div class="field"><label for="f-email">Email <i>*</i></label><input id="f-email" name="email" type="email" autocomplete="email" placeholder="rahim@example.com" required></div>
    </div>
    <div class="pair">
      <div class="field"><label for="f-phone">Mobile number</label><input id="f-phone" name="phone" type="tel" inputmode="numeric" autocomplete="tel" placeholder="01712345678" aria-describedby="f-phone-help">
        <p class="help hint" id="f-phone-help"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M8 5v3.667M8 10.8v.2M13.667 8A5.667 5.667 0 1 1 2.333 8a5.667 5.667 0 0 1 11.334 0Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#8E1414"/></svg>Enter an 11-digit number, e.g. 01712345678.</p>
      </div>
      <div class="field"><label for="f-uni">Your university</label>
        <div class="select">
          <select id="f-uni" name="university">
            <option value="" selected disabled hidden>Select your university</option>
            @foreach ($universities as $uni)
              <option>{{ $uni }}</option>
            @endforeach
          </select>
          <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M5 7.5l5 5 5-5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#6F7A8C"/></svg>
        </div>
      </div>
    </div>
    <div class="field"><label for="f-msg">Message <i>*</i></label><textarea id="f-msg" name="message" maxlength="1000" placeholder="Assalamu alaikum — I graduated in 2018 and live in Chattogram. Can I join as a General member and attach to the CTG chapter?" required aria-describedby="f-count"></textarea><p class="help" id="f-count"><span>0</span> of 1,000 characters</p></div>
  </div>
  <label class="consent"><input type="checkbox" name="consent" required checked><span class="box" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M5.917 10.292l2.625 2.625 5.541-5.542" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#fff"/></svg></span><span>I agree that PUBA may store these details to reply to me. Read our <a href="#">privacy policy</a>.</span></label>
  <button class="btn btn-navy send" type="submit"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M17.5 2.5l-9.167 9.167m0 0L2.5 8.333 17.5 2.5l-5.833 15-3.334-5.833Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#fff"/></svg>Send message</button>
  <p class="form-note" role="status" hidden>Thanks — this form isn’t connected to the secretariat yet, so your message was not sent. Please email <a href="mailto:info@pubabd.org">info@pubabd.org</a> for now.</p>
</form>
