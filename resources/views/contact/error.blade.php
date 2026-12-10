{{-- Field error helper (Figma Field v3, state=Error): alert icon + red caption. Pass $field. --}}
@error($field)
  <p class="cp-help cp-error" id="cp-{{ $field }}-error"><img src="{{ asset('images/contact-page/icon-alert.svg') }}" width="16" height="16" alt="">{{ $message }}</p>
@enderror
