{{--
  "Send us a message": Figma Contact v3 › Message form (219:4954).
  Posts to ContactController@store; on error the request redirects back here with old input.
--}}
@php
    // Chosen topic: what was sent last time, else ?topic= (e.g. from the Partnerships card), else General
    $requested = request()->query('topic');
    $topic = $errors->any()
        ? old('topic')
        : (in_array($requested, array_keys($contact['topics']), true) ? $requested : 'general');
@endphp

<div class="cp-card" id="send-message">
  <div class="cp-card-head">
    <h2>Send us a message</h2>
    <p>Fields marked * are required.</p>
  </div>

  @if (session('contact_sent'))
    <div class="cp-notice cp-sent" role="status">
      <span class="cp-sent-icon"><img src="{{ asset('images/contact-page/icon-check.svg') }}" width="14" height="14" alt=""></span>
      <p><strong>Message sent.</strong> Thank you, {{ session('contact_sent') }}. The secretariat will reply to you by email.</p>
    </div>
  @elseif ($errors->any())
    <div class="cp-notice cp-failed" role="alert">
      <img src="{{ asset('images/contact-page/icon-alert.svg') }}" width="16" height="16" alt="">
      <p>Your message wasn’t sent. Please check the {{ $errors->count() === 1 ? 'field' : 'fields' }} marked below.</p>
    </div>
  @endif

  <form class="cp-form" method="POST" action="{{ route('contact.store') }}">
    @csrf

    <div class="cp-fields">
      <fieldset @class(['cp-topic', 'cp-invalid' => $errors->has('topic')]) @if ($errors->has('topic')) aria-describedby="cp-topic-error" @endif>
        <legend class="cp-label">What’s it about?</legend>
        <div class="cp-chips">
          @foreach ($contact['topics'] as $value => $label)
            <label class="cp-chip">
              <input type="radio" name="topic" value="{{ $value }}" @checked($topic === $value) required>
              <span>{{ $label }}</span>
            </label>
          @endforeach
        </div>
        @include('contact.error', ['field' => 'topic'])
      </fieldset>

      <div class="cp-pair">
        <div @class(['cp-field', 'cp-invalid' => $errors->has('name')])>
          <label class="cp-label" for="cp-name">Full name <span class="cp-req" aria-hidden="true">*</span></label>
          <input class="cp-control" id="cp-name" name="name" type="text" value="{{ old('name') }}" placeholder="Rahim Uddin" autocomplete="name" maxlength="100" required @if ($errors->has('name')) aria-invalid="true" aria-describedby="cp-name-error" @endif>
          @include('contact.error', ['field' => 'name'])
        </div>

        <div @class(['cp-field', 'cp-invalid' => $errors->has('email')])>
          <label class="cp-label" for="cp-email">Email <span class="cp-req" aria-hidden="true">*</span></label>
          <input class="cp-control" id="cp-email" name="email" type="email" value="{{ old('email') }}" placeholder="rahim@example.com" autocomplete="email" maxlength="255" required @if ($errors->has('email')) aria-invalid="true" aria-describedby="cp-email-error" @endif>
          @include('contact.error', ['field' => 'email'])
        </div>
      </div>

      <div class="cp-pair">
        <div @class(['cp-field', 'cp-invalid' => $errors->has('phone')])>
          <label class="cp-label" for="cp-phone">Mobile number</label>
          <input class="cp-control" id="cp-phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="01712345678" autocomplete="tel" inputmode="tel" maxlength="20" @if ($errors->has('phone')) aria-invalid="true" aria-describedby="cp-phone-error" @endif>
          @include('contact.error', ['field' => 'phone'])
        </div>

        <div @class(['cp-field', 'cp-invalid' => $errors->has('university')])>
          <label class="cp-label" for="cp-university">Your university</label>
          <div class="cp-select">
            <select class="cp-control" id="cp-university" name="university" autocomplete="organization" @if ($errors->has('university')) aria-invalid="true" aria-describedby="cp-university-error" @endif>
              <option value="">Select your university</option>
              @foreach ($contact['universities'] as $university)
                <option value="{{ $university }}" @selected(old('university') === $university)>{{ $university }}</option>
              @endforeach
            </select>
            <img src="{{ asset('images/contact-page/icon-chevron-down.svg') }}" width="20" height="20" alt="">
          </div>
          @include('contact.error', ['field' => 'university'])
        </div>
      </div>

      <div @class(['cp-field', 'cp-invalid' => $errors->has('message')])>
        <label class="cp-label" for="cp-message">Message <span class="cp-req" aria-hidden="true">*</span></label>
        <textarea class="cp-control" id="cp-message" name="message" rows="4" maxlength="1000" placeholder="Assalamu alaikum — I graduated in 2018 and live in Chattogram. Can I join as a General member and attach to the CTG chapter?" required @if ($errors->has('message')) aria-invalid="true" aria-describedby="cp-message-error cp-message-count" @else aria-describedby="cp-message-count" @endif>{{ old('message') }}</textarea>
        @include('contact.error', ['field' => 'message'])
        <p class="cp-help" id="cp-message-count">{{ number_format(mb_strlen(old('message', ''))) }} of 1,000 characters</p>
      </div>
    </div>

    <div @class(['cp-consent-row', 'cp-invalid' => $errors->has('consent')])>
      <div class="cp-consent">
        <span class="cp-check">
          <input id="cp-consent" name="consent" type="checkbox" value="1" @checked(old('consent')) required @if ($errors->has('consent')) aria-invalid="true" aria-describedby="cp-consent-error" @endif>
          <span><img src="{{ asset('images/contact-page/icon-check.svg') }}" width="14" height="14" alt=""></span>
        </span>
        <label for="cp-consent">I agree that PUBA may store these details to reply to me. <a href="#">Read our privacy policy.</a></label>
      </div>
      @include('contact.error', ['field' => 'consent'])
    </div>

    <button class="btn btn-navy cp-send" type="submit">
      <img src="{{ asset('images/contact-page/icon-send.svg') }}" width="20" height="20" alt="">Send message
    </button>
  </form>
</div>
